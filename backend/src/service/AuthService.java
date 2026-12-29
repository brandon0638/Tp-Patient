package service;

import model.Utilisateur;
import repository.UtilisateurRepository;

import org.mindrot.jbcrypt.BCrypt;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;

@Service
public class AuthService {

    @Autowired
    private UtilisateurRepository utilisateurRepository;

    // Authentifie un utilisateur avec son email et son mot de passe.
    
    public Utilisateur authentifier(String email, String motDePasse)
            throws Exception {

        // Vérifier les informations reçues
        if (email == null || email.trim().isEmpty() || motDePasse == null || motDePasse.isEmpty()) {
            return null;
        }

        //Rechercher le compte dans la base de données
        Utilisateur utilisateur = utilisateurRepository.findByEmail(email.trim());

        // Vérifier que le compte existe
        if (utilisateur == null) {
            return null;
        }

        //Vérifier le mot de passe avec BCrypt
        boolean motDePasseValide = BCrypt.checkpw(motDePasse,utilisateur.getMotDePasseHash());

        if (!motDePasseValide) {
            return null;
        }

        // Retourner l'utilisateur authentifié
        return utilisateur;
    }
}
