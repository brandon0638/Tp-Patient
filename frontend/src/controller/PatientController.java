package controller;

import com.annotation.Controllerako;
import com.annotation.UrlMapping;
import com.annotation.WebAPI;
import com.annotation.Param;
import com.annotation.Auth;
import com.annotation.Role;

import model.Patient;
import service.PatientService;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Component;

import java.util.List;

@Controllerako
@Component
public class PatientController{
    @Autowired
    private PatientService service;

    //GET /patients
    @Auth
    @Role({"MEDECIN","PATIENT"})
    @WebAPI
    @UrlMapping(value="/patients",method="GET")
    public List<Patient> findAll() throws Exception{
        return service.findAll();
    }


    //GET /patients/detail
    @Auth
    @Role({"MEDECIN","PATIENT"})
    @WebAPI
    @UrlMapping(value="/patients/detail",method="GET")
    public Patient findById(@Param("id") int id) throws Exception{
        return service.findById(id);
    }


    //create POST /patients
    @Auth
    @Role({"MEDECIN"})
    @WebAPI
    @UrlMapping(value="/patients",method="POST")
    public Patient create(@Param("patient") Patient patient) throws Exception{
        return service.create(patient);
    }


    //update POST /patients/update
    @Auth
    @Role({"MEDECIN"})
    @WebAPI
    @UrlMapping(value="/patients/update",method="POST")
    public String update(@Param("patient") Patient patient) throws Exception{
        boolean result = service.update(patient);
        if(result){
            return "Patient modifie avec succes";
        }
        return "Patient introuvable";
    }

    //delete POST /patients/delete
    @Auth
    @Role({"MEDECIN"})
    @WebAPI
    @UrlMapping(value="/patients/delete",method="POST")
    public String delete(@Param("id") int id) throws Exception{
        boolean result = service.delete(id);

        if(result){
            return "Patient supprimer avec succes";
        }

        return "Patient introuvable";
    }


}