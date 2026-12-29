package controller;

import com.annotation.Controllerako;
import com.annotation.UrlMapping;
import com.annotation.WebAPI;
import com.annotation.Auth;
import com.annotation.Role;

import model.Etablissement;
import service.EtablissementService;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Component;

import java.util.List;

@Controllerako
@Component
public class EtablissementController {

    @Autowired
    private EtablissementService service;

    @Auth
    @Role({"MEDECIN"})
    @WebAPI
    @UrlMapping(value = "/etablissements", method = "GET")
    public List<Etablissement> findAll() throws Exception {
        return service.findAll();
    }
}