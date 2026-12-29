package controller;

import com.annotation.Controllerako;
import com.annotation.UrlMapping;
import com.annotation.WebAPI;
import com.annotation.Param;
import com.annotation.Auth;
import com.annotation.Role;
import com.session.SessionAko;

import com.exception.BadRequestException;
import com.exception.ForbiddenException;
import com.exception.UnauthorizedException;

import model.Ordonnance;
import model.Consultation;
import repository.ConsultationRepository;
import service.OrdonnanceService;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Component;

import java.util.Objects;

@Controllerako
@Component
public class OrdonnanceController {

    @Autowired
    private OrdonnanceService service;

    // POST /ordonnances
    @Auth
    @Role({"MEDECIN"})
    @WebAPI
    @UrlMapping(value = "/ordonnances", method = "POST")
    public Ordonnance create(
            @Param("ordonnance") Ordonnance ordonnance,
            SessionAko session) throws Exception {

        // 1. Vérifier la session du médecin
        Integer idMedecin = (Integer) session.get("idMedecin");

        if (idMedecin == null) {
            throw new UnauthorizedException(
                    "Aucun médecin connecté"
            );
        }

        // 2. Vérifier les données reçues
        if (ordonnance == null) {
            throw new BadRequestException(
                    "Les données de l'ordonnance sont absentes"
            );
        }

        int idConsultation = ordonnance.getIdConsultation();

        if (idConsultation <= 0) {
            throw new BadRequestException(
                    "Identifiant de consultation invalide"
            );
        }

        // 3. Rechercher la consultation
        ConsultationRepository consultationRepository =
                new ConsultationRepository();

        Consultation consultation =
                consultationRepository.findById(idConsultation);

        if (consultation == null) {
            throw new BadRequestException(
                    "Consultation inexistante (ID : "
                    + idConsultation + ")"
            );
        }

        // 4. Vérifier que le médecin possède cette consultation
        Integer idMedecinConsultation =
                consultation.getIdMedecin();

        System.out.println(
                "ID MEDECIN SESSION : " + idMedecin
        );

        System.out.println(
                "ID MEDECIN CONSULTATION : "
                + idMedecinConsultation
        );

        if (!Objects.equals(
                idMedecinConsultation,
                idMedecin)) {

            throw new ForbiddenException(
                    "Vous ne pouvez pas créer une ordonnance "
                    + "pour cette consultation. "
                    + "Médecin connecté : " + idMedecin
                    + ", médecin de la consultation : "
                    + idMedecinConsultation
            );
        }

        // 5. Vérifier qu'il existe au moins une ligne
        if (ordonnance.getLignes() == null
                || ordonnance.getLignes().isEmpty()) {

            throw new BadRequestException(
                    "Une ordonnance doit contenir au moins "
                    + "un médicament"
            );
        }

        // 6. Enregistrer l'ordonnance
        try {
            return service.create(ordonnance);

        } catch (IllegalArgumentException e) {
            throw new BadRequestException(e.getMessage());
        }
    }

    // GET /ordonnances/detail?id=1
    @Auth
    @Role({"MEDECIN", "PATIENT"})
    @WebAPI
    @UrlMapping(value = "/ordonnances/detail", method = "GET")
    public Ordonnance findById(
            @Param("id") int id,
            SessionAko session) throws Exception {

        Ordonnance ordonnance = service.findById(id);

        if (ordonnance == null) {
            return null;
        }

        verifierAcces(ordonnance, session);

        return ordonnance;
    }

    // GET /ordonnances/consultation?id=2
    @Auth
    @Role({"MEDECIN", "PATIENT"})
    @WebAPI
    @UrlMapping(value = "/ordonnances/consultation", method = "GET")
    public Ordonnance findByConsultationId(
            @Param("id") int id,
            SessionAko session) throws Exception {

        Ordonnance ordonnance =
                service.findByConsultationId(id);

        if (ordonnance == null) {
            return null;
        }

        verifierAcces(ordonnance, session);

        return ordonnance;
    }

    // Vérifier les droits d'accès à l'ordonnance
    private void verifierAcces(
            Ordonnance ordonnance,
            SessionAko session) throws Exception {

        Integer idPatient = (Integer) session.get("idPatient");

        // Si c'est un patient, vérifier qu'il consulte
        // uniquement ses propres ordonnances.
        if (idPatient != null) {

            Consultation consultation =
                    new ConsultationRepository()
                            .findById(ordonnance.getIdConsultation());

            if (consultation == null
                    || !Objects.equals(
                            consultation.getIdPatient(),
                            idPatient)) {

                throw new ForbiddenException(
                        "Accès refusé à cette ordonnance"
                );
            }
        }
    }
}
