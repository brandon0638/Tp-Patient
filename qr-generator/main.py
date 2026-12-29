from api import get_all_consultations
from qr_generator import generate_qr_code


def main():

    print("======================================")
    print("  GENERATEUR DE QR CODES CONSULTATIONS")
    print("======================================")

    try:
        consultations = get_all_consultations()

        print(
            f"{len(consultations)} consultation(s) récupérée(s)"
        )
        print()

        for consultation in consultations:
            generate_qr_code(consultation)

        print()
        print("Génération terminée.")

    except Exception as e:
        print("Erreur :", e)


if __name__ == "__main__":
    main()
