<script setup>
import {
    Layers,
    Sparkles,
    Crown,
    MoveHorizontal,
    Sun,
    Feather,
    Waves,
    PanelTop,
    Ruler,
    Wrench,
    Clock,
} from 'lucide-vue-next';

import ModelsDescription from "./ModelsDescription.vue";

// Selos de confiança exibidos abaixo do botão (edite conforme a realidade da loja)
const confianca = [
    { icon: Ruler, label: 'Feita sob medida' },
    { icon: Wrench, label: 'Instalação inclusa' },
    { icon: Clock, label: 'Resposta em até 24h' },
];

const type = {
    title: 'Cortinas',
    description: 'Trazem elegância e aconchego, controlando a\n luz e valorizando seu ambiente.'
};

const models = [
    {
        name: 'Prega',
        title: 'Prega Macho',
        fabric: 'Linho',
        fabrics: ['Linho', 'Voil', 'Veludo'],
        description: 'Caimento impecável e sofisticado, com volume e movimento natural no tecido.',
        additional: 'Combina com diversos tecidos e estilos. Um clássico que nunca sai de moda.',
        highlights: [
            { icon: Sparkles, label: 'Volume e caimento marcado' },
            { icon: Layers, label: 'Pode ser dupla (linho + voil)' },
            { icon: Crown, label: 'Estilo clássico' },
        ],
        images: ['/images/modelos/prega-linho.jpg', '/images/modelos/prega-linho-veludo.jpg', '/images/modelos/prega-voil.png'],
        ambientes: [
            { icon: 'Sofa', label: 'Sala de Estar' },
            { icon: 'Bed', label: 'Quarto' },
            { icon: 'Briefcase', label: 'Escritório' }
        ]
    },
    {
        name: 'Ilhós',
        title: 'Ilhós',
        fabric: 'Linho',
        fabrics: ['Linho', 'Voil'],
        description: 'Moderna e prática, com argolas metálicas que deslizam com facilidade.',
        additional: 'Ótima para controlar a luz e dar um toque industrial ao ambiente.',
        highlights: [
            { icon: MoveHorizontal, label: 'Desliza com facilidade' },
            { icon: Sun, label: 'Bom controle de luz' },
            { icon: Sparkles, label: 'Visual contemporâneo' },
        ],
        images: ['/images/modelos/ilhos.png'],
        ambientes: [
            { icon: 'Sofa', label: 'Sala de Estar' },
            { icon: 'Bed', label: 'Quarto' },
            { icon: 'Monitor', label: 'Home Office' }
        ]
    },
    {
        name: 'Franzido',
        title: 'Franzido',
        fabric: 'Voil',
        fabrics: ['Voil', 'Linho'],
        description: 'Ondas suaves e naturais que trazem leveza, textura e um toque romântico.',
        additional: 'Filtra a luz com delicadeza e deixa o ambiente acolhedor.',
        highlights: [
            { icon: Feather, label: 'Leve e delicada' },
            { icon: Sun, label: 'Luz suave e difusa' },
            { icon: Waves, label: 'Ondas naturais' },
        ],
        images: ['/images/modelos/prega-voil.png'],
        ambientes: [
            { icon: 'Bed', label: 'Quarto' },
            { icon: 'Sofa', label: 'Sala de Estar' }
        ]
    },
    {
        name: 'Wave',
        title: 'Wave',
        fabric: 'Linho',
        fabrics: ['Linho', 'Voil'],
        description: 'Ondas uniformes criadas por trilho especial, para um visual contemporâneo.',
        additional: 'Acabamento clean e minimalista, ideal para ambientes modernos.',
        highlights: [
            { icon: Waves, label: 'Ondas uniformes' },
            { icon: Sparkles, label: 'Visual minimalista' },
            { icon: MoveHorizontal, label: 'Trilho especial' },
        ],
        images: ['/images/modelos/prega-linho.jpg'],
        ambientes: [
            { icon: 'Sofa', label: 'Sala de Estar' },
            { icon: 'Briefcase', label: 'Escritório' },
            { icon: 'Utensils', label: 'Cozinha' }
        ]
    },
    {
        name: 'Xale',
        title: 'Xale',
        fabric: 'Veludo',
        fabrics: ['Veludo', 'Linho'],
        description: 'Clássica e elegante, com acabamento que simula um xale sobreposto.',
        additional: 'Traz luxo e sofisticação a ambientes formais e de alto padrão.',
        highlights: [
            { icon: Crown, label: 'Visual sofisticado' },
            { icon: Layers, label: 'Efeito sobreposto' },
            { icon: Sparkles, label: 'Ideal para ambientes formais' },
        ],
        images: ['/images/modelos/prega-linho-veludo.jpg'],
        ambientes: [
            { icon: 'Sofa', label: 'Sala de Estar' },
            { icon: 'Bed', label: 'Quarto' },
            { icon: 'Briefcase', label: 'Escritório' }
        ]
    },
    {
        name: 'Bandô',
        title: 'Bandô',
        fabric: 'Linho',
        fabrics: ['Linho', 'Veludo'],
        description: 'Acabamento superior que esconde o trilho e valoriza a janela.',
        additional: 'Pode ser usado sozinho ou combinado com outras cortinas.',
        highlights: [
            { icon: PanelTop, label: 'Esconde o trilho' },
            { icon: Layers, label: 'Combina com outras cortinas' },
            { icon: Sparkles, label: 'Acabamento superior' },
        ],
        images: ['/images/modelos/ilhos.png'],
        ambientes: [
            { icon: 'Sofa', label: 'Sala de Estar' },
            { icon: 'Utensils', label: 'Cozinha' },
            { icon: 'Briefcase', label: 'Escritório' }
        ]
    }
];
</script>

<template>
    <ModelsDescription
        :type="type"
        :models="models"
        :confianca="confianca"
        default-model="Prega"
    />
</template>
