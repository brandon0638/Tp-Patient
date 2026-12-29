package controller;

import com.annotation.Controllerako;
import com.annotation.UrlMapping;
import com.annotation.WebAPI;
import com.annotation.Param;
import com.annotation.Auth;
import com.annotation.Role;
import com.session.SessionAko;

import model.Consultation;
import service.ConsultationService;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Component;

import java.util.Collections;
import java.util.List;

@Controllerako
@Component
public class ConsultationController {

    @Autowired
    private ConsultationService service;

    // POST /consultations
    // Créer une consultation
    @Auth
    @Role({"MEDECIN"})
    @WebAPI
    @UrlMapping(value = "/consultations", method = "POST")
    public Consultation create(
            @Param("consultation") Consultation consultation,
            SessionAko session) throws Exception {

        // Récupérer le médecin connecté depuis la session
        Integer idMedecin = (Integer) session.get("idMedecin");

        if (idMedecin == null) {
            throw new IllegalStateException(
                    "Aucun médecin connecté"
            );
        }

        return service.create(consultation, idMedecin);
    }

    // GET /consultations/detail?id=1
    // Consulter le détail d'une consultation
    @Auth
    @Role({"MEDECIN", "PATIENT"})
    @WebAPI
    @UrlMapping(value = "/consultations/detail", method = "GET")
    public Consultation findById(
            @Param("id") int id,
            SessionAko session) throws Exception {

        Consultation consultation = service.findById(id);

        if (consultation == null) {
            return null;
        }

        Integer idPatient = (Integer) session.get("idPatient");

        // Un patient ne peut consulter que ses propres consultations
        if (idPatient != null
                && idPatient != consultation.getIdPatient()) {

            return null;
        }

        return consultation;
    }

    // GET /consultations/patient?id=1
    // Récupérer l'historique des consultations d'un patient
    @Auth
    @Role({"MEDECIN", "PATIENT"})
    @WebAPI
    @UrlMapping(value = "/consultations/patient", method = "GET")
    public List<Consultation> findByPatientId(
            @Param("id") int id,
            SessionAko session) throws Exception {

        Integer idPatient = (Integer) session.get("idPatient");

        // Un patient ne peut consulter que son propre historique
        if (idPatient != null && idPatient != id) {
            return Collections.emptyList();
        }

        return service.findByPatientId(id);
    }
}
