package controller;

import com.annotation.Controllerako;
import com.annotation.UrlMapping;
import com.annotation.WebAPI;
import com.annotation.Param;
import com.annotation.Auth;
import com.annotation.Role;
import com.session.SessionAko;

import model.Patient;
import service.PatientService;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Component;

import java.util.Collections;
import java.util.List;

@Controllerako
@Component
public class PatientController {

    @Autowired
    private PatientService service;

    // GET /patients
    @Auth
    @Role({"MEDECIN", "PATIENT"})
    @WebAPI
    @UrlMapping(value = "/patients", method = "GET")
    public List<Patient> getAll(SessionAko session) throws Exception {

        Integer idPatient = (Integer) session.get("idPatient");

        // Un patient ne voit que son propre dossier
        if (idPatient != null) {
            Patient patient = service.findById(idPatient);

            if (patient == null) {
                return Collections.emptyList();
            }

            return Collections.singletonList(patient);
        }

        // Un médecin voit tous les patients
        return service.getAll();
    }

    // GET /patients/detail?id=...
    @Auth
    @Role({"MEDECIN", "PATIENT"})
    @WebAPI
    @UrlMapping(value = "/patients/detail", method = "GET")
    public Patient findById(
            @Param("id") int id,
            SessionAko session) throws Exception {

        Integer idPatient = (Integer) session.get("idPatient");

        // Si c'est un patient, il ne peut consulter que son dossier
        if (idPatient != null && idPatient != id) {
            return null;
        }

        return service.findById(id);
    }

    // POST /patients
    @Auth
    @Role({"MEDECIN"})
    @WebAPI
    @UrlMapping(value = "/patients", method = "POST")
    public Patient create(
            @Param("patient") Patient patient) throws Exception {

        return service.create(patient);
    }

    // POST /patients/update
    @Auth
    @Role({"MEDECIN"})
    @WebAPI
    @UrlMapping(value = "/patients/update", method = "POST")
    public String update(
            @Param("patient") Patient patient) throws Exception {

        boolean result = service.update(patient);

        if (result) {
            return "Patient modifie avec succes";
        }

        return "Patient introuvable";
    }

    // POST /patients/delete
    @Auth
    @Role({"MEDECIN"})
    @WebAPI
    @UrlMapping(value = "/patients/delete", method = "POST")
    public String delete(
            @Param("id") int id) throws Exception {

        boolean result = service.delete(id);

        if (result) {
            return "Patient supprime avec succes";
        }

        return "Patient introuvable";
    }
}
