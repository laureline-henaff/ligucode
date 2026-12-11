"""Construit la matrice de compatibilité et détecte les séries candidates."""

import json
import re
import sys
from pathlib import Path
from urllib.request import urlopen


DOSSIER = Path(__file__).resolve().parent
CATALOGUE = "https://raw.githubusercontent.com/docker-library/official-images/master/library/"
SERIE = r"[1-9][0-9]*\.[0-9]+"
MOTEURS = ("mysql", "mariadb")


def ordre(serie):
    return tuple(map(int, serie.split(".")))


def prochaine_serie(composant, actuelle, catalogue):
    groupes = [ligne.removeprefix("Tags: ").split(", ")
               for ligne in catalogue.splitlines() if ligne.startswith("Tags: ")]
    if composant == "php":
        series = {tag.removesuffix("-apache") for groupe in groupes for tag in groupe
                  if re.fullmatch(SERIE + "-apache", tag)}
    else:
        series = {tag for groupe in groupes if "lts" in groupe for tag in groupe
                  if re.fullmatch(SERIE, tag)}
    if not series:
        raise ValueError(f"Aucune série officielle trouvée pour {composant}")
    return min((serie for serie in series if ordre(serie) > ordre(actuelle)),
               key=ordre, default=None)


def essai(moteur, php, source, cible):
    migration = cible if source == cible else f"{source} → {cible}"
    return {"moteur": moteur, "php": php, "source": source, "cible": cible,
            "nom": f"PHP {php} / {moteur} {migration}"}


def main():
    evenement, sortie = sys.argv[1:]
    versions = json.loads((DOSSIER / "versions.json").read_text(encoding="utf-8"))
    if set(versions) != {"php", *MOTEURS} or any(
        not isinstance(version, str) or not re.fullmatch(SERIE, version)
        for version in versions.values()
    ):
        raise ValueError("versions.json doit définir les séries PHP, MySQL et MariaDB")

    essais = [essai(moteur, versions["php"], versions[moteur], versions[moteur])
              for moteur in MOTEURS]
    propositions = []
    if evenement in {"schedule", "workflow_dispatch"}:
        for composant, actuelle in versions.items():
            with urlopen(CATALOGUE + composant, timeout=20) as reponse:
                cible = prochaine_serie(composant, actuelle, reponse.read().decode())
            if cible is None:
                print(f"{composant} : aucune série suivante après {actuelle}")
                continue
            print(f"{composant} : {actuelle} → {cible}")
            propositions.append({"composant": composant, "actuelle": actuelle, "cible": cible})
            if composant == "php":
                essais.extend(essai(moteur, cible, versions[moteur], versions[moteur])
                              for moteur in MOTEURS)
            else:
                essais.append(essai(composant, versions["php"], actuelle, cible))

    with open(sortie, "a", encoding="utf-8") as fichier:
        print("essais=" + json.dumps({"include": essais}), file=fichier)
        print("propositions=" + json.dumps({"include": propositions}), file=fichier)
        print("candidats=" + str(bool(propositions)).lower(), file=fichier)


if __name__ == "__main__":
    main()
