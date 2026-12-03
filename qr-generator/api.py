import requests

from config import BASE_URL, API_URL, LOGIN_URL


def get_available_routes():
    response = requests.get(BASE_URL)

    # Le framework peut répondre 404,
    # mais sa réponse contient quand même les routes disponibles.
    print("Réponse de l'application Java :")
    print(response.text)

    return response.text


def get_all_patients():
    session = requests.Session()

    # Connexion au framework
    login_response = session.get(
        LOGIN_URL,
        params={
            "role": "MEDECIN"
        }
    )

    print("Connexion API :", login_response.text)

    login_response.raise_for_status()

    # Appel de /patients avec la meme session
    response = session.get(API_URL)

    response.raise_for_status()

    return response.json()