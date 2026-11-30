package quizz;

import java.util.ArrayList;
import java.util.List;

/**
 * Un quizz : une liste de questions et le score du joueur.
 * JSON : { "quizz": [ question* ] }
 */
public class Quizz {

    private List<Question> questions = new ArrayList<>();
    private int score;
    private int indexCourant;

    public List<Question> getQuestions() {
        return questions;
    }

    /** Ajoute une question au quizz. */
    public void ajouterQuestion(Question q) {
        questions.add(q);
    }

    /** La question à laquelle le joueur doit répondre, ou null si le quizz est terminé. */
    public Question questionCourante() {
        if (indexCourant >= questions.size()) {
            return null;
        }
        return questions.get(indexCourant);
    }

    /**
     * Vérifie la réponse du joueur ("c'est mon dernier mot"), met à jour le score
     * et passe à la question suivante.
     * @return true si la réponse est juste
     */
     public boolean repondre(List<Reponse> choix) {
        Question q = questionCourante();
        if (q == null) {
            return false;          // plus de question
        }
        boolean juste = q.verifier(choix);
        if (juste) {
            score++;
        }
        indexCourant++;
        return juste;
    }

    public int getScore() {
        return score;
    }
}
