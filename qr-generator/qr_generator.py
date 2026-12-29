import os
import qrcode

from config import QR_BASE_URL, CDN_PATH


def generate_qr_code(consultation):
    consultation_id = consultation["id"]

    url = f"{QR_BASE_URL}/{consultation_id}"

    consultation_directory = os.path.join(
        CDN_PATH,
        str(consultation_id),
        "qrcode"
    )

    os.makedirs(consultation_directory, exist_ok=True)

    qr_file = os.path.join(
        consultation_directory,
        "1-qrcode.jpeg"
    )

    if os.path.exists(qr_file):
        print(
            f"[EXISTE] Consultation {consultation_id} : "
            "QR déjà présent"
        )
        return

    qr = qrcode.make(url)
    qr = qr.convert("RGB")

    qr.save(qr_file, format="JPEG")

    print(f"[CREATION] Consultation {consultation_id}")
    print(f"           URL : {url}")
    print(f"           Fichier : {qr_file}")