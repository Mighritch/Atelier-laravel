<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdvisorController extends Controller
{
    public function show(Request $request)
    {
        $age = $request->query('age');
        $interet = $request->query('interet');
        
        $conseil = $this->genererConseil($age, $interet);
        
        return view('advisor.show', [
            'age' => $age,
            'interet' => $interet,
            'conseil' => $conseil
        ]);
    }
    
    private function genererConseil($age, $interet)
    {
        $conseils = [
            'developpement' => [
                '18-25' => 'Commencez par apprendre les bases : HTML, CSS, JavaScript. Ensuite, explorez un framework comme React ou Vue.js. Perfectivez vos compétences avec des projets pratiques.',
                '26-35' => 'Considérez la spécialisation : développement backend avec PHP/Laravel, Python/Django, ou Node.js. Pensez aux architectures microservices et aux bonnes pratiques DevOps.',
                '36-45' => 'Pensez à l\'architecture logicielle, aux bonnes pratiques et peut-être à un rôle de lead developer. Votre expérience est précieuse pour guider les juniors.',
                '46+' => 'Partagez votre expérience : mentoring, formation, ou architecture de systèmes complexes. Votre vision à long terme est un atout précieux.'
            ],
            'design' => [
                '18-25' => 'Apprenez les principes de base du design et les outils comme Figma ou Adobe XD. Construisez un portfolio diversifié.',
                '26-35' => 'Spécialisez-vous en UI/UX design et construisez un portfolio solide. Comprenez les méthodologies de design thinking.',
                '36-45' => 'Pensez à des rôles de direction artistique ou de gestion d\'équipe design. Votre expérience peut façonner des visions créatives.',
                '46+' => 'Devenez consultant ou formateur en design. Votre expertise peut inspirer la nouvelle génération de designers.'
            ],
            'default' => [
                '18-25' => 'C\'est le moment idéal pour explorer différents domaines et trouver votre passion ! Expérimentez sans crainte.',
                '26-35' => 'Concentrez-vous sur le développement de compétences spécialisées dans votre domaine. Construisez votre expertise.',
                '36-45' => 'Pensez à élargir vos compétences vers la gestion ou le leadership. Votre expérience est un atout précieux.',
                '46+' => 'Votre expérience est précieuse - pensez au mentoring ou au consulting. Partagez votre savoir.'
            ]
        ];
        
        if ($age >= 18 && $age <= 25) {
            $categorieAge = '18-25';
        } elseif ($age >= 26 && $age <= 35) {
            $categorieAge = '26-35';
        } elseif ($age >= 36 && $age <= 45) {
            $categorieAge = '36-45';
        } else {
            $categorieAge = '46+';
        }
        
        // Normaliser la clé d'intérêt
        $interet = strtolower($interet);
        
        if ($interet && isset($conseils[$interet][$categorieAge])) {
            return $conseils[$interet][$categorieAge];
        }
        
        return $conseils['default'][$categorieAge];
    }
}