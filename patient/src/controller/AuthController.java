package controller;

import com.annotation.Controllerako;
import com.annotation.UrlMapping;
import com.annotation.WebAPI;
import com.annotation.Param;

import com.session.SessionAko;

import java.util.ArrayList;
import java.util.List;
import org.springframework.stereotype.Component;

@Controllerako
@Component
public class AuthController {

    private static final String AUTH_KEY = "user";
    private static final String ROLE_KEY = "roles";

    
    
    // LOGIN DE TEST GET /login?role=MEDECIN
    //http://localhost:8080/patient/login?role=MEDECIN
  

    @WebAPI
    @UrlMapping(value = "/login",method = "GET")
    public String login(@Param("role") String role,SessionAko session) {

        if (role == null || (!role.equals("MEDECIN") && !role.equals("PATIENT")))  {

            return "Role invalide";
        }

        session.set(AUTH_KEY, "user-test");

        List<String> roles = new ArrayList<>();
        roles.add(role);

        session.set(ROLE_KEY, roles);

        return "Connexion OK - role = " + role;
    }

    
    //LOGOUT GET /logout
   

    @WebAPI
    @UrlMapping(value = "/logout",method = "GET")
    public String logout(SessionAko session) {

        session.remove(AUTH_KEY);
        session.remove(ROLE_KEY);

        return "Deconnexion OK";
    }
}