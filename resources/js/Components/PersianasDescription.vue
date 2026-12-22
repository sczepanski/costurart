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
    Shield,
    Thermometer,
    Eye,
} from 'lucide-vue-next';

import ModelsDescription from "./ModelsDescription.vue";

// Selos de confiança exibidos abaixo do botão (edite conforme a realidade da loja)
const confianca = [
    { icon: Ruler, label: 'Feita sob medida' },
    { icon: Wrench, label: 'Instalação inclusa' },
    { icon: Clock, label: 'Resposta em até 24h' },
];

const type = {
    title: 'Persianas',
    description: 'Controle preciso de luz e privacidade, com design moderno e\n funcional para qualquer ambiente.'
};

const models = [
    {
        name: 'Horizontal',
        title: 'Persiana Horizontal',
        fabric: 'Alumínio',
        fabrics: ['Alumínio', 'PVC'],
        description: 'Clássica e versátil, com lâminas horizontais que permitem controle preciso da luz.',
        additional: 'Ideal para escritórios e residências, oferece excelente privacidade e controle solar.',
        highlights: [
            { icon: Sun, label: 'Controle preciso de luz' },
            { icon: Shield, label: 'Alta durabilidade' },
            { icon: Sparkles, label: 'Fácil limpeza' },
        ],
        images: ['/images/modelos/persiana-horizontal.jpg'],
        ambientes: [
            { icon: 'Monitor', label: 'Escritório' },
            { icon: 'Sofa', label: 'Sala de Estar' },
            { icon: 'Utensils', label: 'Cozinha' }
        ]
    },
    {
        name: 'Vertical',
        title: 'Persiana Vertical',
        fabric: 'Tecido',
        fabrics: ['Tecido', 'PVC'],
        description: 'Lâminas verticais que giram 180°, permitindo controle total da entrada de luz.',
        additional: 'Perfeita para janelas grandes e portas de vidro, traz elegância e funcionalidade.',
        highlights: [
            { icon: MoveHorizontal, label: 'Gira 180°' },
            { icon: Waves, label: 'Visual moderno' },
            { icon: Sun, label: 'Bom controle de luz' },
        ],
        images: ['/images/modelos/persiana-vertical.jpg'],
        ambientes: [
            { icon: 'Sofa', label: 'Sala de Estar' },
            { icon: 'Briefcase', label: 'Escritório' },
            { icon: 'Utensils', label: 'Cozinha' }
        ]
    },
    {
        name: 'Rolô',
        title: 'Persiana Rolô',
        fabric: 'Tecido Blackout',
        fabrics: ['Tecido Blackout', 'Tecido Solar', 'Screen'],
        description: 'Prática e moderna, com sistema de enrolamento que ocupa pouco espaço.',
        additional: 'Disponível em diversos tecidos, desde os que bloqueiam 100% da luz até os filtrantes.',
        highlights: [
            { icon: Eye, label: 'Blackout disponível' },
            { icon: Sparkles, label: 'Design compacto' },
            { icon: Thermometer, label: 'Controle térmico' },
        ],
        images: ['/images/modelos/persiana-rolo.jpg'],
        ambientes: [
            { icon: 'Bed', label: 'Quarto' },
            { icon: 'Monitor', label: 'Home Office' },
            { icon: 'Sofa', label: 'Sala de TV' }
        ]
    },
    {
        name: 'Romana',
        title: 'Persiana Romana',
        fabric: 'Tecido',
        fabrics: ['Tecido', 'Bambu'],
        description: 'Elegante com lâminas que se empilham ao serem levantadas, criando um visual sofisticado.',
        additional: 'Combina funcionalidade de persiana com a elegância de cortina, ideal para ambientes refinados.',
        highlights: [
            { icon: Crown, label: 'Visual sofisticado' },
            { icon: Layers, label: 'Lâminas empilháveis' },
            { icon: Sparkles, label: 'Estilo único' },
        ],
        images: ['/images/modelos/persiana-romana.jpg'],
        ambientes: [
            { icon: 'Sofa', label: 'Sala de Estar' },
            { icon: 'Bed', label: 'Quarto' },
            { icon: 'Briefcase', label: 'Escritório' }
        ]
    },
    {
        name: 'Motorizada',
        title: 'Persiana Motorizada',
        fabric: 'Alumínio',
        fabrics: ['Alumínio', 'Tecido'],
        description: 'Conforto máximo com controle remoto ou automação, ideal para janelas de difícil acesso.',
        additional: 'Pode ser integrada a sistemas de automação residencial, programando horários de abertura/fechamento.',
        highlights: [
            { icon: Sparkles, label: 'Controle remoto' },
            { icon: Crown, label: 'Automação disponível' },
            { icon: Shield, label: 'Conforto total' },
        ],
        images: ['/images/modelos/persiana-motorizada.jpg'],
        ambientes: [
            { icon: 'Sofa', label: 'Sala de Estar' },
            { icon: 'Bed', label: 'Quarto' },
            { icon: 'Monitor', label: 'Home Office' }
        ]
    }
];
</script>

<template>
    <ModelsDescription
        :type="type"
        :models="models"
        :confianca="confianca"
        default-model="Horizontal"
    />
</template>
