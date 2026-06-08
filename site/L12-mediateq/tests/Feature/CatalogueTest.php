<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Tests fonctionnels pour le catalogue Mediateq.
 *
 * Ces tests vérifient que les routes et vues du catalogue
 * répondent correctement (sans base de données).
 */
class CatalogueTest extends TestCase
{
    /**
     * La page d'accueil redirige vers le catalogue.
     */
    public function test_accueil_redirige_vers_catalogue(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/catalogue');
    }

    /**
     * La page de recherche simple s'affiche correctement.
     */
    public function test_page_recherche_simple_accessible(): void
    {
        $response = $this->get('/catalogue');

        $response->assertStatus(200);
        $response->assertViewIs('recherche.simple');
    }

    /**
     * Le formulaire de recherche simple est bien présent.
     */
    public function test_page_recherche_contient_formulaire(): void
    {
        $response = $this->get('/catalogue');

        $response->assertSee('searchText', false);
        $response->assertSee('searchType', false);
        $response->assertSee('Lancer la recherche');
    }

    /**
     * La soumission de recherche avec un texte vide retourne les résultats.
     */
    public function test_recherche_simple_retourne_resultats(): void
    {
        $response = $this->post('/catalogue/recherche', [
            'searchText' => '',
            'searchType' => 'tout',
        ]);

        $response->assertStatus(200);
        $response->assertViewIs('recherche.resultats');
    }

    /**
     * La recherche par type livre retourne la vue résultats.
     */
    public function test_recherche_par_type_livre(): void
    {
        $response = $this->post('/catalogue/recherche', [
            'searchText' => 'php',
            'searchType' => 'livre',
        ]);

        $response->assertStatus(200);
        $response->assertViewIs('recherche.resultats');
        $response->assertViewHas('livres');
        $response->assertViewHas('dvds');
        $response->assertViewHas('revues');
    }

    /**
     * La page nouveautés s'affiche correctement.
     */
    public function test_page_nouveautes_accessible(): void
    {
        $response = $this->get('/catalogue/nouveautes');

        $response->assertStatus(200);
        $response->assertViewIs('nouveautes.index');
        $response->assertSee('Nouveautés');
    }

    /**
     * La page FAQ s'affiche correctement.
     */
    public function test_page_faq_accessible(): void
    {
        $response = $this->get('/catalogue/faq');

        $response->assertStatus(200);
        $response->assertSee('FAQ');
    }

    /**
     * La page de recherche avancée s'affiche correctement.
     */
    public function test_page_recherche_avancee_accessible(): void
    {
        $response = $this->get('/catalogue/recherche-avancee');

        $response->assertStatus(200);
        $response->assertSee('développer');
    }

    /**
     * Une route inexistante retourne 404.
     */
    public function test_route_inexistante_retourne_404(): void
    {
        $response = $this->get('/catalogue/inexistant');

        $response->assertStatus(404);
    }
}
