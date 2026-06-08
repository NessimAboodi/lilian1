<?php

namespace Tests\Unit;

use App\Models\Document;
use App\Models\Livre;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Tests unitaires du modèle Livre.
 *
 * Ces tests vérifient la configuration du modèle (table, clé primaire,
 * champs fillable, relations Eloquent) SANS accès à la base de données.
 *
 * Ils permettent de s'assurer que le modèle est correctement défini 
 */
class LivreModelTest extends TestCase
{
    // ─── Instanciation ───────────────────────────────────────────────

    /**
     * On peut instancier le modèle sans erreur.
     */
    #[Test]
    public function le_modele_peut_etre_instancie(): void
    {
        $livre = new Livre();
        $this->assertInstanceOf(Livre::class, $livre);
    }

    // ─── Configuration de la table ───────────────────────────────────

    /**
     * Le modèle pointe sur la table 'livre'.
     */
    #[Test]
    public function la_table_est_livre(): void
    {
        $livre = new Livre();
        $this->assertEquals('livre', $livre->getTable());
    }

    /**
     * La clé primaire est 'idDocument'.
     */
    #[Test]
    public function la_cle_primaire_est_idDocument(): void
    {
        $livre = new Livre();
        $this->assertEquals('idDocument', $livre->getKeyName());
    }

    /**
     * La clé primaire n'est pas auto-incrémentée.
     */
    #[Test]
    public function la_cle_primaire_nest_pas_auto_incrementee(): void
    {
        $livre = new Livre();
        $this->assertFalse($livre->getIncrementing());
    }

    /**
     * Le modèle n'a pas de timestamps (created_at / updated_at).
     */
    #[Test]
    public function il_ny_a_pas_de_timestamps(): void
    {
        $livre = new Livre();
        $this->assertFalse($livre->usesTimestamps());
    }

    // ─── Champs fillable ─────────────────────────────────────────────

    /**
     * Les champs ISBN, auteur et collection sont mass-assignables.
     */
    #[Test]
    public function les_champs_fillable_sont_corrects(): void
    {
        $livre = new Livre();
        $fillable = $livre->getFillable();

        $this->assertContains('ISBN', $fillable);
        $this->assertContains('auteur', $fillable);
        $this->assertContains('collection', $fillable);
    }

    /**
     * idDocument n'est pas dans les fillable (c'est la clé primaire).
     */
    #[Test]
    public function idDocument_nest_pas_fillable(): void
    {
        $livre = new Livre();
        $this->assertNotContains('idDocument', $livre->getFillable());
    }

    // ─── Relation Eloquent ───────────────────────────────────────────

    /**
     * La méthode document() retourne bien une relation BelongsTo.
     */
    #[Test]
    public function la_relation_document_est_un_belongsto(): void
    {
        $livre = new Livre();
        $relation = $livre->document();

        $this->assertInstanceOf(BelongsTo::class, $relation);
    }

    /**
     * La relation document() pointe vers le modèle Document.
     */
    #[Test]
    public function la_relation_document_pointe_vers_le_modele_document(): void
    {
        $livre = new Livre();
        $relation = $livre->document();

        $this->assertInstanceOf(Document::class, $relation->getRelated());
    }

    /**
     * La relation utilise la bonne foreign key.
     */
    #[Test]
    public function la_relation_utilise_la_foreign_key_idDocument(): void
    {
        $livre = new Livre();
        $foreignKey = $livre->document()->getForeignKeyName();

        $this->assertEquals('idDocument', $foreignKey);
    }

    // ─── Affectation de masse ─────────────────────────────────────────

    /**
     * On peut affecter des valeurs via le constructeur (mass assignment).
     */
    #[Test]
    public function on_peut_creer_un_livre_avec_des_attributs(): void
    {
        $livre = new Livre([
            'ISBN'       => '978-2-07-040850-4',
            'auteur'     => 'Victor Hugo',
            'collection' => 'Folio classique',
        ]);

        $this->assertEquals('978-2-07-040850-4', $livre->ISBN);
        $this->assertEquals('Victor Hugo', $livre->auteur);
        $this->assertEquals('Folio classique', $livre->collection);
    }
}
