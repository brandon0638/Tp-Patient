import os
import qrcode

from config import QR_BASE_URL, CDN_PATH


def generate_qr_code(patient):
    patient_id = patient["id"]

    url = f"{QR_BASE_URL}/{patient_id}"

    patient_directory = os.path.join(
        CDN_PATH,
        str(patient_id),
        "qrcode"
    )

    os.makedirs(patient_directory, exist_ok=True)

    qr_file = os.path.join(
        patient_directory,
        "1-qrcode.jpeg"
    )

    if os.path.exists(qr_file):
        print(f"[EXISTE] Patient {patient_id} : QR déjà présent")
        return

    qr = qrcode.make(url)

    qr = qr.convert("RGB")

    qr.save(
        qr_file,
        format="JPEG"
    )

    print(f"[CREATION] Patient {patient_id}")
    print(f"           URL : {url}")
    print(f"           Fichier : {qr_file}")