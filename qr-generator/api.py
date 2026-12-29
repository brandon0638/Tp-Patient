import requests

from config import BASE_URL, API_URL, LOGIN_URL


def get_available_routes():
    response = requests.get(BASE_URL)

    print("Réponse de l'application Java :")
    print(response.text)

    return response.text


def get_all_consultations():
    session = requests.Session()

    # Connexion avec le compte médecin de test
    login_response = session.post(
        LOGIN_URL,
        data={
            "email": "hery.rakoto@gmail.com",
            "motDePasse": "Medecin123!"
        }
    )

    print("Connexion API :", login_response.text)

    login_response.raise_for_status()

    # Récupérer toutes les consultations
    response = session.get(API_URL)

    response.raise_for_status()

    return response.json()
