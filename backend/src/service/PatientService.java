package service;

import model.Patient;
import repository.PatientRepository;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class PatientService {

    @Autowired
    private PatientRepository repository;

    public Patient create(Patient patient) throws Exception {

        // Enregistrer le patient dans MySQL
        Patient savedPatient = repository.save(patient);

        // Retourner le patient enregistré
        return savedPatient;
    }

    public List<Patient> getAll() throws Exception {
        return repository.getAll();
    }

    public Patient findById(int id) throws Exception {
        return repository.findById(id);
    }

    public boolean update(Patient patient) throws Exception {
        return repository.update(patient);
    }

    public boolean delete(int id) throws Exception {
        return repository.delete(id);
    }
}
