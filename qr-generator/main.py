from api import get_all_patients
from qr_generator import generate_qr_code


def main():
    print("======================================")
    print("   GENERATEUR DE QR CODES PATIENTS")
    print("======================================")

    try:
        patients = get_all_patients()

        print(f"{len(patients)} patient(s) recupere(s)")
        print()

        for patient in patients:
            generate_qr_code(patient)

        print()
        print("Generation terminee.")

    except Exception as e:
        print("Erreur :", e)


if __name__ == "__main__":
    main()