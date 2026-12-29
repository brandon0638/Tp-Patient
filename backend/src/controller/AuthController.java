package controller;

import com.annotation.Controllerako;
import com.annotation.UrlMapping;
import com.annotation.WebAPI;
import com.annotation.Param;
import com.session.SessionAko;
import com.annotation.Auth;


import model.Utilisateur;
import service.AuthService;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Component;

import java.util.Map;
import java.util.LinkedHashMap;
import java.util.Collections;
import java.util.List;

@Controllerako
@Component
public class AuthController {

    private static final String AUTH_KEY = "user";
    private static final String ROLE_KEY = "roles";

    @Autowired
    private AuthService authService;

    // Connexion réelle d'un utilisateur.
   
    @WebAPI
    @UrlMapping(value = "/login", method = "POST")
    public String login(
            @Param("email") String email,
            @Param("motDePasse") String motDePasse,
            SessionAko session) throws Exception {

        //Vérifier les identifiants
        Utilisateur utilisateur = authService.authentifier(email, motDePasse);

        // Refuser si les identifiants sont incorrects
        if (utilisateur == null) {
            return "Email ou mot de passe incorrect";
        }

        // Récupérer le véritable rôle depuis la base
        String role = utilisateur.getRole();

        if (!"MEDECIN".equals(role) && !"PATIENT".equals(role)) {
            return "Rôle utilisateur invalide";
        }

        //Enregistrer l'identité dans la session
        session.set(AUTH_KEY, utilisateur.getId());

        //Enregistrer le rôle dans la session
        List<String> roles = Collections.singletonList(role);
        session.set(ROLE_KEY, roles);

        //Enregistrer les identifiants du profil
        session.set("idMedecin", utilisateur.getIdMedecin());
        session.set("idPatient", utilisateur.getIdPatient());

        return "Connexion réussie - rôle : " + role;
    }

    // Récupérer les informations de l'utilisateur connecté

    @Auth
    @WebAPI
    @UrlMapping(value = "/me", method = "GET")
    public Map<String, Object> me(SessionAko session) {

        Map<String, Object> resultat = new LinkedHashMap<>();

        // Identifiant du compte utilisateur
        Object userId = session.get("user");

        // Récupérer les rôles
        Object rolesObj = session.get("roles");

        String role = null;

        if (rolesObj instanceof List) {
            List<?> roles = (List<?>) rolesObj;

            if (!roles.isEmpty()) {
                role = String.valueOf(roles.get(0));
            }
        }

        // Construire la réponse
        resultat.put("userId", userId);
        resultat.put("role", role);
        resultat.put("idMedecin", session.get("idMedecin"));
        resultat.put("idPatient", session.get("idPatient"));
        resultat.put("connecte", userId != null && role != null);

        return resultat;
    }

    //Déconnexion.
    
    @WebAPI
    @UrlMapping(value = "/logout", method = "GET")
    public String logout(SessionAko session) {
        session.invalidate();
        return "Déconnexion réussie";
    }
}
