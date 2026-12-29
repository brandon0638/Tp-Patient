package service;

import model.Etablissement;
import repository.EtablissementRepository;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class EtablissementService {

    @Autowired
    private EtablissementRepository repository;

    public List<Etablissement> findAll() throws Exception {
        return repository.findAll();
    }
}
