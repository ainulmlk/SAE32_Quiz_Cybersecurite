package quizz;

/**
 * Une réponse possible à une question.
 * JSON : { "type": ..., "contenu": ..., "valide": ... }
 */
public class Reponse {

    private String contenu;   // texte de la réponse
    private boolean valide;   // true si c'est une bonne réponse
    private String explications;   // peut être null

    public Reponse(String contenu, boolean valide, String explications) {
        this.contenu = contenu;
        this.valide = valide;
        this.explications = explications;
    }

    /** Pour les réponses sans explication. */
    public Reponse(String contenu, boolean valide) {
        this(contenu, valide, null);
    }

    public String getContenu() {
        return contenu;
    }

    public boolean isValide() {
        return valide;
    }

    public String getExplications() {
        return explications;
    }
}
