<?php

namespace App\Support;

/**
 * Canonical mock data for the Law Firm / Legal template — mirrors
 * legal/react src/data/{mock,types}.ts.
 *
 * Raw values (party names, case numbers, values, dates) live here; human labels
 * render via the JS i18n bundle (areas, statuses, deadline/hearing/fee types).
 * The resolved arrays are serialized into the page (window.LE) so the Alpine
 * stores (le-legal: cases/movements/deadlines/hearings/clients/lawyers/fees)
 * read the same source. All dates are computed relative to "now" so deadlines
 * and hearings always land around the current week / month.
 */
class LeData
{
    /** @var array<string,list<string>> Curated Unsplash IDs per category. */
    private const IMG = [
        'law' => [
            '1589829545856-d10d557cf95f',
            '1505664194779-8beaceb93744',
            '1450101499163-c8848c66ca85',
            '1521791136064-7986c2920216',
            '1575505586569-646b2ca898fc',
            '1593115057322-e94b77572f20',
            '1454165804606-c3d57bc86b40',
            '1507679799987-c73779587ccf',
            '1423592707957-3b212afa6733',
            '1479142506502-19b3a3b7ff33',
        ],
        'people' => [
            '1500648767791-00dcc994a43e',
            '1494790108377-be9c29b29330',
            '1507003211169-0a1dd7228f2d',
            '1438761681033-6461ffad8d80',
            '1633332755192-727a05c4013d',
            '1573496359142-b8d87734a5a2',
        ],
    ];

    /** djb2-style 32-bit hash of a string. */
    private static function imgHash(string $s): int
    {
        $h = 0;
        $len = strlen($s);
        for ($i = 0; $i < $len; $i++) {
            $h = (($h * 31) + ord($s[$i])) & 0xFFFFFFFF;
        }

        return $h < 0 ? $h + 0x100000000 : $h;
    }

    /** Unsplash CDN URL. */
    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** Deterministic photo URL for a content card. */
    public static function photoUrl(string $seed, int $i, int $w = 800, int $h = 600): string
    {
        $ids = self::IMG['law'];

        return self::unsplash($ids[self::imgHash("{$seed}-{$i}") % count($ids)], $w, $h);
    }

    /** Deterministic avatar URL for a lawyer. */
    private static function av(int $seed): string
    {
        $ids = self::IMG['people'];

        return self::unsplash($ids[self::imgHash("adv-{$seed}") % count($ids)], 120, 120);
    }

    /** ISO date at midnight, `offsetDays` from today. */
    private static function dayISO(int $offsetDays): string
    {
        $d = new \DateTime('now', new \DateTimeZone('UTC'));
        $d->modify(($offsetDays >= 0 ? '+' : '').$offsetDays.' days');
        $d->setTime(0, 0, 0);

        return $d->format('Y-m-d\TH:i:s.000\Z');
    }

    /** ISO date-time at `hour`:`minute`, `offsetDays` from today. */
    private static function dateTimeISO(int $offsetDays, int $hour, int $minute = 0): string
    {
        $d = new \DateTime('now', new \DateTimeZone('UTC'));
        $d->modify(($offsetDays >= 0 ? '+' : '').$offsetDays.' days');
        $d->setTime($hour, $minute, 0);

        return $d->format('Y-m-d\TH:i:s.000\Z');
    }

    /** @return list<array<string,mixed>> Lawyers (equipe / sócios). */
    public static function lawyers(): array
    {
        return [
            ['id' => 'adv-1', 'name' => 'Dra. Helena Vasconcelos', 'oab' => 'OAB/SP 142.380', 'specialty' => 'civel', 'email' => 'helena@vmadvocacia.com.br', 'phone' => '+55 (11) 98123-4001', 'bio' => 'Sócia-fundadora, atua há 18 anos em contencioso cível e contratos empresariais.', 'partner' => true, 'avatar' => self::av(1)],
            ['id' => 'adv-2', 'name' => 'Dr. Marcelo Tavares', 'oab' => 'OAB/SP 158.901', 'specialty' => 'trabalhista', 'email' => 'marcelo@vmadvocacia.com.br', 'phone' => '+55 (11) 98123-4002', 'bio' => 'Sócio, especialista em direito do trabalho e negociações coletivas.', 'partner' => true, 'avatar' => self::av(2)],
            ['id' => 'adv-3', 'name' => 'Dra. Beatriz Nogueira', 'oab' => 'OAB/SP 201.554', 'specialty' => 'tributario', 'email' => 'beatriz@vmadvocacia.com.br', 'phone' => '+55 (11) 98123-4003', 'bio' => 'Coordenadora tributária, mestre em direito fiscal e planejamento tributário.', 'partner' => false, 'avatar' => self::av(3)],
            ['id' => 'adv-4', 'name' => 'Dr. Rafael Andrade', 'oab' => 'OAB/SP 233.117', 'specialty' => 'criminal', 'email' => 'rafael@vmadvocacia.com.br', 'phone' => '+55 (11) 98123-4004', 'bio' => 'Advogado criminalista, atuação em tribunais do júri e defesa empresarial.', 'partner' => false, 'avatar' => self::av(4)],
            ['id' => 'adv-5', 'name' => 'Dra. Camila Prado', 'oab' => 'OAB/SP 248.770', 'specialty' => 'familia', 'email' => 'camila@vmadvocacia.com.br', 'phone' => '+55 (11) 98123-4005', 'bio' => 'Especialista em direito de família e sucessões, mediadora certificada.', 'partner' => false, 'avatar' => self::av(5)],
            ['id' => 'adv-6', 'name' => 'Dr. Lucas Ferreira', 'oab' => 'OAB/SP 261.339', 'specialty' => 'civel', 'email' => 'lucas@vmadvocacia.com.br', 'phone' => '+55 (11) 98123-4006', 'bio' => 'Advogado associado, atuação em recuperação de crédito e execuções.', 'partner' => false, 'avatar' => self::av(6)],
        ];
    }

    /** @return list<array<string,mixed>> Clients (PF / PJ). */
    public static function clients(): array
    {
        return [
            ['id' => 'cli-1', 'name' => 'Construtora Horizonte Ltda', 'kind' => 'pj', 'document' => '12.345.678/0001-90', 'email' => 'juridico@horizonte.com.br', 'phone' => '+55 (11) 3555-1001', 'city' => 'São Paulo / SP', 'since' => self::dayISO(-820)],
            ['id' => 'cli-2', 'name' => 'Mariana Castro Lima', 'kind' => 'pf', 'document' => '123.456.789-01', 'email' => 'mariana.lima@email.com', 'phone' => '+55 (11) 99711-2002', 'city' => 'São Paulo / SP', 'since' => self::dayISO(-610)],
            ['id' => 'cli-3', 'name' => 'TechNova Sistemas S.A.', 'kind' => 'pj', 'document' => '98.765.432/0001-10', 'email' => 'legal@technova.com', 'phone' => '+55 (11) 3555-1003', 'city' => 'Campinas / SP', 'since' => self::dayISO(-540)],
            ['id' => 'cli-4', 'name' => 'João Pedro Almeida', 'kind' => 'pf', 'document' => '987.654.321-00', 'email' => 'jp.almeida@email.com', 'phone' => '+55 (11) 99711-2004', 'city' => 'Guarulhos / SP', 'since' => self::dayISO(-470)],
            ['id' => 'cli-5', 'name' => 'Supermercados Bom Preço Ltda', 'kind' => 'pj', 'document' => '23.456.789/0001-21', 'email' => 'rh@bompreco.com.br', 'phone' => '+55 (11) 3555-1005', 'city' => 'Osasco / SP', 'since' => self::dayISO(-430)],
            ['id' => 'cli-6', 'name' => 'Fernanda Ribeiro Souza', 'kind' => 'pf', 'document' => '321.654.987-22', 'email' => 'fernanda.souza@email.com', 'phone' => '+55 (11) 99711-2006', 'city' => 'São Paulo / SP', 'since' => self::dayISO(-390)],
            ['id' => 'cli-7', 'name' => 'Indústria MetalForte S.A.', 'kind' => 'pj', 'document' => '34.567.890/0001-32', 'email' => 'fiscal@metalforte.com.br', 'phone' => '+55 (11) 3555-1007', 'city' => 'São Bernardo / SP', 'since' => self::dayISO(-360)],
            ['id' => 'cli-8', 'name' => 'Roberto Carlos Mendes', 'kind' => 'pf', 'document' => '456.789.123-33', 'email' => 'roberto.mendes@email.com', 'phone' => '+55 (11) 99711-2008', 'city' => 'Santo André / SP', 'since' => self::dayISO(-330)],
            ['id' => 'cli-9', 'name' => 'Clínica Vida Saudável Ltda', 'kind' => 'pj', 'document' => '45.678.901/0001-43', 'email' => 'adm@vidasaudavel.com.br', 'phone' => '+55 (11) 3555-1009', 'city' => 'São Paulo / SP', 'since' => self::dayISO(-300)],
            ['id' => 'cli-10', 'name' => 'Patrícia Gomes Ferreira', 'kind' => 'pf', 'document' => '567.891.234-44', 'email' => 'patricia.gomes@email.com', 'phone' => '+55 (11) 99711-2010', 'city' => 'Diadema / SP', 'since' => self::dayISO(-270)],
            ['id' => 'cli-11', 'name' => 'Transportadora Rota Sul Ltda', 'kind' => 'pj', 'document' => '56.789.012/0001-54', 'email' => 'juridico@rotasul.com.br', 'phone' => '+55 (11) 3555-1011', 'city' => 'Cubatão / SP', 'since' => self::dayISO(-240)],
            ['id' => 'cli-12', 'name' => 'Antônio Silva Pereira', 'kind' => 'pf', 'document' => '678.912.345-55', 'email' => 'antonio.pereira@email.com', 'phone' => '+55 (11) 99711-2012', 'city' => 'São Paulo / SP', 'since' => self::dayISO(-210)],
            ['id' => 'cli-13', 'name' => 'Editora Saber & Cia Ltda', 'kind' => 'pj', 'document' => '67.890.123/0001-65', 'email' => 'contato@editorasaber.com.br', 'phone' => '+55 (11) 3555-1013', 'city' => 'São Paulo / SP', 'since' => self::dayISO(-180)],
            ['id' => 'cli-14', 'name' => 'Juliana Martins Costa', 'kind' => 'pf', 'document' => '789.123.456-66', 'email' => 'juliana.costa@email.com', 'phone' => '+55 (11) 99711-2014', 'city' => 'Barueri / SP', 'since' => self::dayISO(-150)],
            ['id' => 'cli-15', 'name' => 'AgroVerde Cooperativa', 'kind' => 'pj', 'document' => '78.901.234/0001-76', 'email' => 'legal@agroverde.coop.br', 'phone' => '+55 (19) 3555-1015', 'city' => 'Ribeirão Preto / SP', 'since' => self::dayISO(-120)],
            ['id' => 'cli-16', 'name' => 'Eduardo Henrique Lopes', 'kind' => 'pf', 'document' => '891.234.567-77', 'email' => 'eduardo.lopes@email.com', 'phone' => '+55 (11) 99711-2016', 'city' => 'São Paulo / SP', 'since' => self::dayISO(-90)],
            ['id' => 'cli-17', 'name' => 'Rede Hoteleira Palmares Ltda', 'kind' => 'pj', 'document' => '89.012.345/0001-87', 'email' => 'juridico@palmares.com.br', 'phone' => '+55 (11) 3555-1017', 'city' => 'São Paulo / SP', 'since' => self::dayISO(-60)],
            ['id' => 'cli-18', 'name' => 'Sandra Regina Oliveira', 'kind' => 'pf', 'document' => '912.345.678-88', 'email' => 'sandra.oliveira@email.com', 'phone' => '+55 (11) 99711-2018', 'city' => 'Mauá / SP', 'since' => self::dayISO(-30)],
        ];
    }

    /** @return list<array<string,mixed>> Cases (processos). */
    public static function cases(): array
    {
        return [
            ['id' => 'proc-1', 'number' => '1002345-12.2024.8.26.0100', 'title' => 'Ação de cobrança — contrato de obra', 'area' => 'civel', 'status' => 'ativo', 'phase' => 'conhecimento', 'clientId' => 'cli-1', 'opposing' => 'Incorporadora Vista Bela Ltda', 'court' => 'TJSP — 12ª Vara Cível', 'value' => 480000, 'responsibleId' => 'adv-1', 'openedDate' => self::dayISO(-210)],
            ['id' => 'proc-2', 'number' => '0034521-78.2024.5.02.0011', 'title' => 'Reclamação trabalhista — horas extras', 'area' => 'trabalhista', 'status' => 'ativo', 'phase' => 'instrucao', 'clientId' => 'cli-5', 'opposing' => 'Carlos Eduardo Nunes', 'court' => 'TRT 2ª Região — 11ª Vara do Trabalho', 'value' => 96500, 'responsibleId' => 'adv-2', 'openedDate' => self::dayISO(-180)],
            ['id' => 'proc-3', 'number' => '5009876-45.2023.4.03.6100', 'title' => 'Execução fiscal — ICMS', 'area' => 'tributario', 'status' => 'ativo', 'phase' => 'execucao', 'clientId' => 'cli-7', 'opposing' => 'Fazenda do Estado de São Paulo', 'court' => 'TJSP — Vara da Fazenda Pública', 'value' => 1240000, 'responsibleId' => 'adv-3', 'openedDate' => self::dayISO(-320)],
            ['id' => 'proc-4', 'number' => '0007654-90.2024.8.26.0050', 'title' => 'Ação penal — crime tributário', 'area' => 'criminal', 'status' => 'ativo', 'phase' => 'instrucao', 'clientId' => 'cli-3', 'opposing' => 'Ministério Público Estadual', 'court' => 'TJSP — 2ª Vara Criminal', 'value' => 0, 'responsibleId' => 'adv-4', 'openedDate' => self::dayISO(-150)],
            ['id' => 'proc-5', 'number' => '1005678-33.2024.8.26.0011', 'title' => 'Divórcio litigioso e partilha', 'area' => 'familia', 'status' => 'ativo', 'phase' => 'conhecimento', 'clientId' => 'cli-2', 'opposing' => 'Marcos Antônio Lima', 'court' => 'TJSP — 3ª Vara de Família', 'value' => 320000, 'responsibleId' => 'adv-5', 'openedDate' => self::dayISO(-120)],
            ['id' => 'proc-6', 'number' => '1009012-21.2024.8.26.0100', 'title' => 'Indenização por danos materiais', 'area' => 'civel', 'status' => 'ativo', 'phase' => 'conhecimento', 'clientId' => 'cli-4', 'opposing' => 'Seguradora Confiança S.A.', 'court' => 'TJSP — 7ª Vara Cível', 'value' => 85000, 'responsibleId' => 'adv-6', 'openedDate' => self::dayISO(-95)],
            ['id' => 'proc-7', 'number' => '0045123-67.2024.5.02.0034', 'title' => 'Reconhecimento de vínculo empregatício', 'area' => 'trabalhista', 'status' => 'ativo', 'phase' => 'conhecimento', 'clientId' => 'cli-8', 'opposing' => 'Transportes Rápido Ltda', 'court' => 'TRT 2ª Região — 34ª Vara do Trabalho', 'value' => 142000, 'responsibleId' => 'adv-2', 'openedDate' => self::dayISO(-88)],
            ['id' => 'proc-8', 'number' => '5012345-89.2024.4.03.6100', 'title' => 'Mandado de segurança — autuação fiscal', 'area' => 'tributario', 'status' => 'ativo', 'phase' => 'conhecimento', 'clientId' => 'cli-11', 'opposing' => 'Receita Federal do Brasil', 'court' => 'JF — 6ª Vara Federal', 'value' => 560000, 'responsibleId' => 'adv-3', 'openedDate' => self::dayISO(-76)],
            ['id' => 'proc-9', 'number' => '1011234-55.2024.8.26.0100', 'title' => 'Rescisão contratual c/c indenização', 'area' => 'civel', 'status' => 'ativo', 'phase' => 'instrucao', 'clientId' => 'cli-9', 'opposing' => 'Fornecedora MedSupply Ltda', 'court' => 'TJSP — 21ª Vara Cível', 'value' => 215000, 'responsibleId' => 'adv-1', 'openedDate' => self::dayISO(-70)],
            ['id' => 'proc-10', 'number' => '0051234-12.2024.5.02.0045', 'title' => 'Ação trabalhista — adicional de insalubridade', 'area' => 'trabalhista', 'status' => 'ativo', 'phase' => 'instrucao', 'clientId' => 'cli-7', 'opposing' => 'Sindicato dos Metalúrgicos', 'court' => 'TRT 2ª Região — 45ª Vara do Trabalho', 'value' => 68000, 'responsibleId' => 'adv-2', 'openedDate' => self::dayISO(-64)],
            ['id' => 'proc-11', 'number' => '1013456-77.2024.8.26.0011', 'title' => 'Guarda compartilhada e alimentos', 'area' => 'familia', 'status' => 'ativo', 'phase' => 'conhecimento', 'clientId' => 'cli-6', 'opposing' => 'Ricardo Souza Neves', 'court' => 'TJSP — 1ª Vara de Família', 'value' => 48000, 'responsibleId' => 'adv-5', 'openedDate' => self::dayISO(-58)],
            ['id' => 'proc-12', 'number' => '0008765-43.2024.8.26.0050', 'title' => 'Defesa criminal — estelionato', 'area' => 'criminal', 'status' => 'ativo', 'phase' => 'conhecimento', 'clientId' => 'cli-12', 'opposing' => 'Ministério Público Estadual', 'court' => 'TJSP — 5ª Vara Criminal', 'value' => 0, 'responsibleId' => 'adv-4', 'openedDate' => self::dayISO(-52)],
            ['id' => 'proc-13', 'number' => '5015678-34.2024.4.03.6100', 'title' => 'Repetição de indébito tributário', 'area' => 'tributario', 'status' => 'ativo', 'phase' => 'recursal', 'clientId' => 'cli-13', 'opposing' => 'União Federal', 'court' => 'TRF 3ª Região', 'value' => 390000, 'responsibleId' => 'adv-3', 'openedDate' => self::dayISO(-300)],
            ['id' => 'proc-14', 'number' => '1015890-99.2024.8.26.0100', 'title' => 'Ação revisional de contrato bancário', 'area' => 'civel', 'status' => 'ativo', 'phase' => 'conhecimento', 'clientId' => 'cli-14', 'opposing' => 'Banco Continental S.A.', 'court' => 'TJSP — 15ª Vara Cível', 'value' => 132000, 'responsibleId' => 'adv-6', 'openedDate' => self::dayISO(-44)],
            ['id' => 'proc-15', 'number' => '0061234-56.2024.5.02.0078', 'title' => 'Rescisão indireta do contrato de trabalho', 'area' => 'trabalhista', 'status' => 'suspenso', 'phase' => 'conhecimento', 'clientId' => 'cli-15', 'opposing' => 'AgroVerde Cooperativa', 'court' => 'TRT 15ª Região — Ribeirão Preto', 'value' => 110000, 'responsibleId' => 'adv-2', 'openedDate' => self::dayISO(-200)],
            ['id' => 'proc-16', 'number' => '1017012-11.2024.8.26.0011', 'title' => 'Inventário e partilha de bens', 'area' => 'familia', 'status' => 'ativo', 'phase' => 'conhecimento', 'clientId' => 'cli-16', 'opposing' => 'Espólio de Manuel Lopes', 'court' => 'TJSP — 2ª Vara de Família e Sucessões', 'value' => 680000, 'responsibleId' => 'adv-5', 'openedDate' => self::dayISO(-36)],
            ['id' => 'proc-17', 'number' => '5018901-22.2024.4.03.6100', 'title' => 'Compensação de créditos de PIS/COFINS', 'area' => 'tributario', 'status' => 'ativo', 'phase' => 'conhecimento', 'clientId' => 'cli-17', 'opposing' => 'Receita Federal do Brasil', 'court' => 'JF — 9ª Vara Federal', 'value' => 920000, 'responsibleId' => 'adv-3', 'openedDate' => self::dayISO(-30)],
            ['id' => 'proc-18', 'number' => '1019234-44.2024.8.26.0100', 'title' => 'Ação de despejo por falta de pagamento', 'area' => 'civel', 'status' => 'ativo', 'phase' => 'execucao', 'clientId' => 'cli-17', 'opposing' => 'Restaurante Sabor & Arte Ltda', 'court' => 'TJSP — 4ª Vara Cível', 'value' => 96000, 'responsibleId' => 'adv-1', 'openedDate' => self::dayISO(-260)],
            ['id' => 'proc-19', 'number' => '0071234-78.2024.5.02.0090', 'title' => 'Ação de equiparação salarial', 'area' => 'trabalhista', 'status' => 'arquivado', 'phase' => 'sentenca', 'clientId' => 'cli-18', 'opposing' => 'Comércio Atlântico Ltda', 'court' => 'TRT 2ª Região — 90ª Vara do Trabalho', 'value' => 54000, 'responsibleId' => 'adv-2', 'openedDate' => self::dayISO(-520)],
            ['id' => 'proc-20', 'number' => '1021456-66.2024.8.26.0011', 'title' => 'Modificação de regime de visitas', 'area' => 'familia', 'status' => 'encerrado', 'phase' => 'sentenca', 'clientId' => 'cli-10', 'opposing' => 'Paulo Sérgio Andrade', 'court' => 'TJSP — 1ª Vara de Família', 'value' => 0, 'responsibleId' => 'adv-5', 'openedDate' => self::dayISO(-480)],
            ['id' => 'proc-21', 'number' => '0009876-21.2024.8.26.0050', 'title' => 'Habeas corpus preventivo', 'area' => 'criminal', 'status' => 'encerrado', 'phase' => 'sentenca', 'clientId' => 'cli-12', 'opposing' => 'Ministério Público Estadual', 'court' => 'TJSP — Câmara Criminal', 'value' => 0, 'responsibleId' => 'adv-4', 'openedDate' => self::dayISO(-410)],
            ['id' => 'proc-22', 'number' => '5023456-88.2024.4.03.6100', 'title' => 'Exclusão do ICMS da base do PIS/COFINS', 'area' => 'tributario', 'status' => 'ativo', 'phase' => 'recursal', 'clientId' => 'cli-7', 'opposing' => 'União Federal', 'court' => 'TRF 3ª Região', 'value' => 1500000, 'responsibleId' => 'adv-3', 'openedDate' => self::dayISO(-350)],
            ['id' => 'proc-23', 'number' => '1025678-33.2024.8.26.0100', 'title' => 'Cobrança de honorários contratuais', 'area' => 'civel', 'status' => 'suspenso', 'phase' => 'conhecimento', 'clientId' => 'cli-13', 'opposing' => 'Gráfica Imprime Já Ltda', 'court' => 'TJSP — 9ª Vara Cível', 'value' => 72000, 'responsibleId' => 'adv-6', 'openedDate' => self::dayISO(-160)],
            ['id' => 'proc-24', 'number' => '0081234-90.2024.5.02.0102', 'title' => 'Ação de assédio moral', 'area' => 'trabalhista', 'status' => 'ativo', 'phase' => 'instrucao', 'clientId' => 'cli-9', 'opposing' => 'Clínica Vida Saudável Ltda', 'court' => 'TRT 2ª Região — 102ª Vara do Trabalho', 'value' => 88000, 'responsibleId' => 'adv-2', 'openedDate' => self::dayISO(-110)],
        ];
    }

    /** @return list<array<string,mixed>> Movements / docket entries (andamentos). */
    public static function movements(): array
    {
        return [
            ['id' => 'mov-1-1', 'caseId' => 'proc-1', 'date' => self::dayISO(-210), 'title' => 'Distribuição da ação', 'description' => 'Petição inicial protocolada e distribuída à 12ª Vara Cível.', 'important' => true],
            ['id' => 'mov-1-2', 'caseId' => 'proc-1', 'date' => self::dayISO(-180), 'title' => 'Citação da parte ré', 'description' => 'Mandado de citação cumprido positivamente.'],
            ['id' => 'mov-1-3', 'caseId' => 'proc-1', 'date' => self::dayISO(-150), 'title' => 'Apresentação de contestação', 'description' => 'Ré apresentou contestação com preliminares de mérito.'],
            ['id' => 'mov-1-4', 'caseId' => 'proc-1', 'date' => self::dayISO(-40), 'title' => 'Despacho saneador', 'description' => 'Juiz fixou pontos controvertidos e deferiu prova pericial.', 'important' => true],
            ['id' => 'mov-1-5', 'caseId' => 'proc-1', 'date' => self::dayISO(-6), 'title' => 'Juntada de laudo pericial', 'description' => 'Perito apresentou laudo contábil; abertura de prazo para manifestação.'],
            ['id' => 'mov-2-1', 'caseId' => 'proc-2', 'date' => self::dayISO(-180), 'title' => 'Ajuizamento da reclamação', 'description' => 'Reclamação trabalhista protocolada.', 'important' => true],
            ['id' => 'mov-2-2', 'caseId' => 'proc-2', 'date' => self::dayISO(-120), 'title' => 'Audiência inicial frustrada', 'description' => 'Conciliação não obtida; designada audiência de instrução.'],
            ['id' => 'mov-2-3', 'caseId' => 'proc-2', 'date' => self::dayISO(-15), 'title' => 'Intimação para audiência', 'description' => 'Partes intimadas para audiência de instrução e julgamento.'],
            ['id' => 'mov-3-1', 'caseId' => 'proc-3', 'date' => self::dayISO(-320), 'title' => 'Citação na execução fiscal', 'description' => 'Executada citada para pagar ou garantir o juízo.', 'important' => true],
            ['id' => 'mov-3-2', 'caseId' => 'proc-3', 'date' => self::dayISO(-200), 'title' => 'Oposição de embargos', 'description' => 'Embargos à execução fiscal opostos pela executada.'],
            ['id' => 'mov-3-3', 'caseId' => 'proc-3', 'date' => self::dayISO(-20), 'title' => 'Decisão sobre penhora', 'description' => 'Deferida penhora online via Sisbajud.'],
            ['id' => 'mov-4-1', 'caseId' => 'proc-4', 'date' => self::dayISO(-150), 'title' => 'Recebimento da denúncia', 'description' => 'Denúncia recebida pelo juízo criminal.', 'important' => true],
            ['id' => 'mov-4-2', 'caseId' => 'proc-4', 'date' => self::dayISO(-90), 'title' => 'Resposta à acusação', 'description' => 'Defesa apresentou resposta à acusação com rol de testemunhas.'],
            ['id' => 'mov-4-3', 'caseId' => 'proc-4', 'date' => self::dayISO(-10), 'title' => 'Designação de audiência', 'description' => 'Audiência de instrução e julgamento agendada.'],
            ['id' => 'mov-5-1', 'caseId' => 'proc-5', 'date' => self::dayISO(-120), 'title' => 'Distribuição do divórcio', 'description' => 'Ação de divórcio litigioso distribuída.', 'important' => true],
            ['id' => 'mov-5-2', 'caseId' => 'proc-5', 'date' => self::dayISO(-60), 'title' => 'Audiência de conciliação', 'description' => 'Tentativa de acordo sobre partilha de bens; sem êxito.'],
            ['id' => 'mov-5-3', 'caseId' => 'proc-5', 'date' => self::dayISO(-5), 'title' => 'Manifestação sobre partilha', 'description' => 'Apresentado pedido de avaliação de imóvel comum.'],
            ['id' => 'mov-6-1', 'caseId' => 'proc-6', 'date' => self::dayISO(-95), 'title' => 'Distribuição da ação', 'description' => 'Ação indenizatória distribuída à 7ª Vara Cível.', 'important' => true],
            ['id' => 'mov-6-2', 'caseId' => 'proc-6', 'date' => self::dayISO(-30), 'title' => 'Contestação da seguradora', 'description' => 'Ré contestou alegando exclusão contratual de cobertura.'],
            ['id' => 'mov-7-1', 'caseId' => 'proc-7', 'date' => self::dayISO(-88), 'title' => 'Ajuizamento', 'description' => 'Reclamação para reconhecimento de vínculo protocolada.', 'important' => true],
            ['id' => 'mov-7-2', 'caseId' => 'proc-7', 'date' => self::dayISO(-12), 'title' => 'Defesa apresentada', 'description' => 'Reclamada apresentou defesa e documentos.'],
            ['id' => 'mov-8-1', 'caseId' => 'proc-8', 'date' => self::dayISO(-76), 'title' => 'Impetração do MS', 'description' => 'Mandado de segurança impetrado com pedido de liminar.', 'important' => true],
            ['id' => 'mov-8-2', 'caseId' => 'proc-8', 'date' => self::dayISO(-50), 'title' => 'Liminar deferida', 'description' => 'Liminar concedida para suspender a exigibilidade do crédito.', 'important' => true],
            ['id' => 'mov-8-3', 'caseId' => 'proc-8', 'date' => self::dayISO(-8), 'title' => 'Informações da autoridade', 'description' => 'Autoridade coatora prestou informações nos autos.'],
            ['id' => 'mov-9-1', 'caseId' => 'proc-9', 'date' => self::dayISO(-70), 'title' => 'Distribuição', 'description' => 'Ação de rescisão contratual distribuída.', 'important' => true],
            ['id' => 'mov-9-2', 'caseId' => 'proc-9', 'date' => self::dayISO(-18), 'title' => 'Réplica apresentada', 'description' => 'Autora apresentou réplica à contestação.'],
            ['id' => 'mov-10-1', 'caseId' => 'proc-10', 'date' => self::dayISO(-64), 'title' => 'Ajuizamento', 'description' => 'Ação de insalubridade protocolada com pedido de perícia.', 'important' => true],
            ['id' => 'mov-10-2', 'caseId' => 'proc-10', 'date' => self::dayISO(-14), 'title' => 'Perícia designada', 'description' => 'Perícia técnica de insalubridade agendada.'],
            ['id' => 'mov-13-1', 'caseId' => 'proc-13', 'date' => self::dayISO(-300), 'title' => 'Distribuição', 'description' => 'Ação de repetição de indébito distribuída.', 'important' => true],
            ['id' => 'mov-13-2', 'caseId' => 'proc-13', 'date' => self::dayISO(-90), 'title' => 'Sentença de procedência', 'description' => 'Sentença julgou procedente o pedido de restituição.', 'important' => true],
            ['id' => 'mov-13-3', 'caseId' => 'proc-13', 'date' => self::dayISO(-25), 'title' => 'Apelação da União', 'description' => 'União interpôs recurso de apelação.'],
            ['id' => 'mov-16-1', 'caseId' => 'proc-16', 'date' => self::dayISO(-36), 'title' => 'Abertura do inventário', 'description' => 'Inventário aberto; nomeada inventariante.', 'important' => true],
            ['id' => 'mov-16-2', 'caseId' => 'proc-16', 'date' => self::dayISO(-9), 'title' => 'Primeiras declarações', 'description' => 'Apresentadas primeiras declarações com relação de bens.'],
            ['id' => 'mov-17-1', 'caseId' => 'proc-17', 'date' => self::dayISO(-30), 'title' => 'Distribuição', 'description' => 'Ação de compensação tributária distribuída.', 'important' => true],
            ['id' => 'mov-17-2', 'caseId' => 'proc-17', 'date' => self::dayISO(-3), 'title' => 'Pedido de tutela', 'description' => 'Requerida tutela de urgência para habilitação dos créditos.'],
            ['id' => 'mov-22-1', 'caseId' => 'proc-22', 'date' => self::dayISO(-350), 'title' => 'Distribuição', 'description' => 'Ação de exclusão do ICMS distribuída.', 'important' => true],
            ['id' => 'mov-22-2', 'caseId' => 'proc-22', 'date' => self::dayISO(-120), 'title' => 'Sentença favorável', 'description' => 'Reconhecido direito à exclusão do ICMS da base de cálculo.', 'important' => true],
            ['id' => 'mov-22-3', 'caseId' => 'proc-22', 'date' => self::dayISO(-30), 'title' => 'Subida ao TRF', 'description' => 'Autos remetidos ao TRF 3ª Região para julgamento da apelação.'],
            ['id' => 'mov-24-1', 'caseId' => 'proc-24', 'date' => self::dayISO(-110), 'title' => 'Ajuizamento', 'description' => 'Ação de assédio moral protocolada.', 'important' => true],
            ['id' => 'mov-24-2', 'caseId' => 'proc-24', 'date' => self::dayISO(-16), 'title' => 'Oitiva de testemunhas', 'description' => 'Designada audiência para oitiva de testemunhas.'],
        ];
    }

    /** @return list<array<string,mixed>> Deadlines (prazos). */
    public static function deadlines(): array
    {
        return [
            ['id' => 'prz-1', 'caseId' => 'proc-1', 'type' => 'Manifestação sobre laudo pericial', 'dueDate' => self::dayISO(2), 'status' => 'pendente', 'responsibleId' => 'adv-1'],
            ['id' => 'prz-2', 'caseId' => 'proc-2', 'type' => 'Razões finais (memoriais)', 'dueDate' => self::dayISO(5), 'status' => 'pendente', 'responsibleId' => 'adv-2'],
            ['id' => 'prz-3', 'caseId' => 'proc-3', 'type' => 'Impugnação à penhora', 'dueDate' => self::dayISO(1), 'status' => 'pendente', 'responsibleId' => 'adv-3'],
            ['id' => 'prz-4', 'caseId' => 'proc-4', 'type' => 'Apresentação de quesitos', 'dueDate' => self::dayISO(3), 'status' => 'pendente', 'responsibleId' => 'adv-4'],
            ['id' => 'prz-5', 'caseId' => 'proc-5', 'type' => 'Manifestação sobre avaliação', 'dueDate' => self::dayISO(6), 'status' => 'pendente', 'responsibleId' => 'adv-5'],
            ['id' => 'prz-6', 'caseId' => 'proc-6', 'type' => 'Réplica à contestação', 'dueDate' => self::dayISO(0), 'status' => 'pendente', 'responsibleId' => 'adv-6'],
            ['id' => 'prz-7', 'caseId' => 'proc-8', 'type' => 'Manifestação sobre informações', 'dueDate' => self::dayISO(4), 'status' => 'pendente', 'responsibleId' => 'adv-3'],
            ['id' => 'prz-8', 'caseId' => 'proc-9', 'type' => 'Especificação de provas', 'dueDate' => self::dayISO(8), 'status' => 'pendente', 'responsibleId' => 'adv-1'],
            ['id' => 'prz-9', 'caseId' => 'proc-13', 'type' => 'Contrarrazões de apelação', 'dueDate' => self::dayISO(9), 'status' => 'pendente', 'responsibleId' => 'adv-3'],
            ['id' => 'prz-10', 'caseId' => 'proc-14', 'type' => 'Emenda à inicial', 'dueDate' => self::dayISO(11), 'status' => 'pendente', 'responsibleId' => 'adv-6'],
            ['id' => 'prz-11', 'caseId' => 'proc-16', 'type' => 'Manifestação Fazenda — ITCMD', 'dueDate' => self::dayISO(13), 'status' => 'pendente', 'responsibleId' => 'adv-5'],
            ['id' => 'prz-12', 'caseId' => 'proc-17', 'type' => 'Aditamento da inicial', 'dueDate' => self::dayISO(7), 'status' => 'pendente', 'responsibleId' => 'adv-3'],
            ['id' => 'prz-13', 'caseId' => 'proc-22', 'type' => 'Contrarrazões de apelação', 'dueDate' => self::dayISO(15), 'status' => 'pendente', 'responsibleId' => 'adv-3'],
            ['id' => 'prz-14', 'caseId' => 'proc-24', 'type' => 'Rol de testemunhas', 'dueDate' => self::dayISO(10), 'status' => 'pendente', 'responsibleId' => 'adv-2'],
            ['id' => 'prz-15', 'caseId' => 'proc-7', 'type' => 'Manifestação sobre documentos', 'dueDate' => self::dayISO(12), 'status' => 'pendente', 'responsibleId' => 'adv-2'],
            ['id' => 'prz-16', 'caseId' => 'proc-1', 'type' => 'Réplica à contestação', 'dueDate' => self::dayISO(-120), 'status' => 'cumprido', 'responsibleId' => 'adv-1', 'doneDate' => self::dayISO(-122)],
            ['id' => 'prz-17', 'caseId' => 'proc-3', 'type' => 'Embargos à execução', 'dueDate' => self::dayISO(-200), 'status' => 'cumprido', 'responsibleId' => 'adv-3', 'doneDate' => self::dayISO(-205)],
            ['id' => 'prz-18', 'caseId' => 'proc-4', 'type' => 'Resposta à acusação', 'dueDate' => self::dayISO(-90), 'status' => 'cumprido', 'responsibleId' => 'adv-4', 'doneDate' => self::dayISO(-92)],
            ['id' => 'prz-19', 'caseId' => 'proc-5', 'type' => 'Contestação', 'dueDate' => self::dayISO(-90), 'status' => 'cumprido', 'responsibleId' => 'adv-5', 'doneDate' => self::dayISO(-95)],
            ['id' => 'prz-20', 'caseId' => 'proc-8', 'type' => 'Petição inicial — MS', 'dueDate' => self::dayISO(-76), 'status' => 'cumprido', 'responsibleId' => 'adv-3', 'doneDate' => self::dayISO(-76)],
            ['id' => 'prz-21', 'caseId' => 'proc-9', 'type' => 'Réplica', 'dueDate' => self::dayISO(-18), 'status' => 'cumprido', 'responsibleId' => 'adv-1', 'doneDate' => self::dayISO(-19)],
            ['id' => 'prz-22', 'caseId' => 'proc-13', 'type' => 'Contrarrazões (1º grau)', 'dueDate' => self::dayISO(-60), 'status' => 'cumprido', 'responsibleId' => 'adv-3', 'doneDate' => self::dayISO(-61)],
            ['id' => 'prz-23', 'caseId' => 'proc-22', 'type' => 'Apelação', 'dueDate' => self::dayISO(-100), 'status' => 'cumprido', 'responsibleId' => 'adv-3', 'doneDate' => self::dayISO(-103)],
            ['id' => 'prz-24', 'caseId' => 'proc-2', 'type' => 'Defesa prévia', 'dueDate' => self::dayISO(-150), 'status' => 'cumprido', 'responsibleId' => 'adv-2', 'doneDate' => self::dayISO(-152)],
            ['id' => 'prz-25', 'caseId' => 'proc-6', 'type' => 'Recolhimento de custas', 'dueDate' => self::dayISO(-90), 'status' => 'cumprido', 'responsibleId' => 'adv-6', 'doneDate' => self::dayISO(-90)],
            ['id' => 'prz-26', 'caseId' => 'proc-16', 'type' => 'Primeiras declarações', 'dueDate' => self::dayISO(-9), 'status' => 'cumprido', 'responsibleId' => 'adv-5', 'doneDate' => self::dayISO(-9)],
            ['id' => 'prz-27', 'caseId' => 'proc-10', 'type' => 'Indicação de assistente técnico', 'dueDate' => self::dayISO(-14), 'status' => 'cumprido', 'responsibleId' => 'adv-2', 'doneDate' => self::dayISO(-15)],
            ['id' => 'prz-28', 'caseId' => 'proc-23', 'type' => 'Manifestação sobre suspensão', 'dueDate' => self::dayISO(-25), 'status' => 'perdido', 'responsibleId' => 'adv-6'],
            ['id' => 'prz-29', 'caseId' => 'proc-19', 'type' => 'Recurso ordinário', 'dueDate' => self::dayISO(-40), 'status' => 'perdido', 'responsibleId' => 'adv-2'],
            ['id' => 'prz-30', 'caseId' => 'proc-15', 'type' => 'Cumprimento de diligência', 'dueDate' => self::dayISO(-18), 'status' => 'perdido', 'responsibleId' => 'adv-2'],
        ];
    }

    /** @return list<array<string,mixed>> Hearings (audiências). */
    public static function hearings(): array
    {
        return [
            ['id' => 'aud-1', 'caseId' => 'proc-2', 'datetime' => self::dateTimeISO(1, 14, 0), 'type' => 'instrucao', 'location' => 'TRT 2ª Região — Sala 11', 'online' => false],
            ['id' => 'aud-2', 'caseId' => 'proc-4', 'datetime' => self::dateTimeISO(2, 9, 30), 'type' => 'instrucao', 'location' => 'Fórum Criminal — Sala 2', 'online' => false],
            ['id' => 'aud-3', 'caseId' => 'proc-5', 'datetime' => self::dateTimeISO(0, 11, 0), 'type' => 'conciliacao', 'location' => 'CEJUSC — Sala virtual', 'online' => true],
            ['id' => 'aud-4', 'caseId' => 'proc-10', 'datetime' => self::dateTimeISO(3, 15, 0), 'type' => 'instrucao', 'location' => 'TRT 2ª Região — Sala 45', 'online' => false],
            ['id' => 'aud-5', 'caseId' => 'proc-11', 'datetime' => self::dateTimeISO(4, 10, 0), 'type' => 'conciliacao', 'location' => 'TJSP — 1ª Vara de Família', 'online' => false],
            ['id' => 'aud-6', 'caseId' => 'proc-24', 'datetime' => self::dateTimeISO(5, 13, 30), 'type' => 'instrucao', 'location' => 'TRT 2ª Região — Sala 102', 'online' => true],
            ['id' => 'aud-7', 'caseId' => 'proc-7', 'datetime' => self::dateTimeISO(6, 9, 0), 'type' => 'una', 'location' => 'TRT 2ª Região — Sala 34', 'online' => false],
            ['id' => 'aud-8', 'caseId' => 'proc-1', 'datetime' => self::dateTimeISO(12, 14, 0), 'type' => 'instrucao', 'location' => 'TJSP — 12ª Vara Cível', 'online' => false],
            ['id' => 'aud-9', 'caseId' => 'proc-9', 'datetime' => self::dateTimeISO(15, 10, 30), 'type' => 'conciliacao', 'location' => 'CEJUSC — Sala virtual', 'online' => true],
            ['id' => 'aud-10', 'caseId' => 'proc-12', 'datetime' => self::dateTimeISO(18, 9, 0), 'type' => 'instrucao', 'location' => 'Fórum Criminal — Sala 5', 'online' => false],
            ['id' => 'aud-11', 'caseId' => 'proc-6', 'datetime' => self::dateTimeISO(20, 16, 0), 'type' => 'conciliacao', 'location' => 'TJSP — 7ª Vara Cível', 'online' => false],
            ['id' => 'aud-12', 'caseId' => 'proc-14', 'datetime' => self::dateTimeISO(22, 11, 0), 'type' => 'conciliacao', 'location' => 'CEJUSC — Sala virtual', 'online' => true],
            ['id' => 'aud-13', 'caseId' => 'proc-16', 'datetime' => self::dateTimeISO(25, 14, 30), 'type' => 'una', 'location' => 'TJSP — 2ª Vara de Família', 'online' => false],
            ['id' => 'aud-14', 'caseId' => 'proc-18', 'datetime' => self::dateTimeISO(27, 10, 0), 'type' => 'julgamento', 'location' => 'TJSP — 4ª Vara Cível', 'online' => false],
            ['id' => 'aud-15', 'caseId' => 'proc-5', 'datetime' => self::dateTimeISO(-60, 10, 0), 'type' => 'conciliacao', 'location' => 'CEJUSC — Sala 3', 'online' => false],
            ['id' => 'aud-16', 'caseId' => 'proc-2', 'datetime' => self::dateTimeISO(-120, 14, 0), 'type' => 'conciliacao', 'location' => 'TRT 2ª Região — Sala 11', 'online' => false],
        ];
    }

    /** @return list<array<string,mixed>> Fees / billing (honorários). */
    public static function fees(): array
    {
        return [
            ['id' => 'hon-1', 'caseId' => 'proc-1', 'clientId' => 'cli-1', 'amount' => 48000, 'kind' => 'contratual', 'status' => 'pago', 'dueDate' => self::dayISO(-180), 'paidDate' => self::dayISO(-178)],
            ['id' => 'hon-2', 'caseId' => 'proc-1', 'clientId' => 'cli-1', 'amount' => 24000, 'kind' => 'exito', 'status' => 'pendente', 'dueDate' => self::dayISO(20)],
            ['id' => 'hon-3', 'caseId' => 'proc-2', 'clientId' => 'cli-5', 'amount' => 18000, 'kind' => 'contratual', 'status' => 'pago', 'dueDate' => self::dayISO(-150), 'paidDate' => self::dayISO(-149)],
            ['id' => 'hon-4', 'caseId' => 'proc-3', 'clientId' => 'cli-7', 'amount' => 62000, 'kind' => 'contratual', 'status' => 'pendente', 'dueDate' => self::dayISO(10)],
            ['id' => 'hon-5', 'caseId' => 'proc-3', 'clientId' => 'cli-7', 'amount' => 31000, 'kind' => 'sucumbencia', 'status' => 'atrasado', 'dueDate' => self::dayISO(-12)],
            ['id' => 'hon-6', 'caseId' => 'proc-4', 'clientId' => 'cli-3', 'amount' => 40000, 'kind' => 'contratual', 'status' => 'pago', 'dueDate' => self::dayISO(-90), 'paidDate' => self::dayISO(-88)],
            ['id' => 'hon-7', 'caseId' => 'proc-5', 'clientId' => 'cli-2', 'amount' => 26000, 'kind' => 'contratual', 'status' => 'pendente', 'dueDate' => self::dayISO(5)],
            ['id' => 'hon-8', 'caseId' => 'proc-6', 'clientId' => 'cli-4', 'amount' => 12000, 'kind' => 'contratual', 'status' => 'pendente', 'dueDate' => self::dayISO(15)],
            ['id' => 'hon-9', 'caseId' => 'proc-7', 'clientId' => 'cli-8', 'amount' => 15000, 'kind' => 'contratual', 'status' => 'pago', 'dueDate' => self::dayISO(-60), 'paidDate' => self::dayISO(-60)],
            ['id' => 'hon-10', 'caseId' => 'proc-8', 'clientId' => 'cli-11', 'amount' => 45000, 'kind' => 'contratual', 'status' => 'pendente', 'dueDate' => self::dayISO(8)],
            ['id' => 'hon-11', 'caseId' => 'proc-9', 'clientId' => 'cli-9', 'amount' => 28000, 'kind' => 'contratual', 'status' => 'atrasado', 'dueDate' => self::dayISO(-5)],
            ['id' => 'hon-12', 'caseId' => 'proc-13', 'clientId' => 'cli-13', 'amount' => 39000, 'kind' => 'exito', 'status' => 'pendente', 'dueDate' => self::dayISO(25)],
            ['id' => 'hon-13', 'caseId' => 'proc-16', 'clientId' => 'cli-16', 'amount' => 54000, 'kind' => 'contratual', 'status' => 'pendente', 'dueDate' => self::dayISO(18)],
            ['id' => 'hon-14', 'caseId' => 'proc-17', 'clientId' => 'cli-17', 'amount' => 72000, 'kind' => 'contratual', 'status' => 'pendente', 'dueDate' => self::dayISO(12)],
            ['id' => 'hon-15', 'caseId' => 'proc-22', 'clientId' => 'cli-7', 'amount' => 120000, 'kind' => 'exito', 'status' => 'pendente', 'dueDate' => self::dayISO(40)],
            ['id' => 'hon-16', 'caseId' => 'proc-18', 'clientId' => 'cli-17', 'amount' => 9600, 'kind' => 'contratual', 'status' => 'pago', 'dueDate' => self::dayISO(-200), 'paidDate' => self::dayISO(-200)],
            ['id' => 'hon-17', 'caseId' => 'proc-24', 'clientId' => 'cli-9', 'amount' => 17000, 'kind' => 'contratual', 'status' => 'pendente', 'dueDate' => self::dayISO(9)],
            ['id' => 'hon-18', 'caseId' => 'proc-11', 'clientId' => 'cli-6', 'amount' => 8000, 'kind' => 'consulta', 'status' => 'pago', 'dueDate' => self::dayISO(-40), 'paidDate' => self::dayISO(-40)],
        ];
    }

    /** @return list<array<string,mixed>> Documents (mock metadata). */
    public static function documents(): array
    {
        return [
            ['id' => 'doc-1-1', 'caseId' => 'proc-1', 'name' => 'Petição inicial.pdf', 'date' => self::dayISO(-210), 'size' => '1,8 MB'],
            ['id' => 'doc-1-2', 'caseId' => 'proc-1', 'name' => 'Contrato de obra.pdf', 'date' => self::dayISO(-209), 'size' => '3,2 MB'],
            ['id' => 'doc-1-3', 'caseId' => 'proc-1', 'name' => 'Laudo pericial contábil.pdf', 'date' => self::dayISO(-6), 'size' => '5,1 MB'],
            ['id' => 'doc-2-1', 'caseId' => 'proc-2', 'name' => 'Reclamação trabalhista.pdf', 'date' => self::dayISO(-180), 'size' => '920 KB'],
            ['id' => 'doc-2-2', 'caseId' => 'proc-2', 'name' => 'Cartões de ponto.pdf', 'date' => self::dayISO(-179), 'size' => '2,4 MB'],
            ['id' => 'doc-3-1', 'caseId' => 'proc-3', 'name' => 'CDA — certidão de dívida.pdf', 'date' => self::dayISO(-320), 'size' => '640 KB'],
            ['id' => 'doc-3-2', 'caseId' => 'proc-3', 'name' => 'Embargos à execução.pdf', 'date' => self::dayISO(-200), 'size' => '1,1 MB'],
            ['id' => 'doc-4-1', 'caseId' => 'proc-4', 'name' => 'Denúncia.pdf', 'date' => self::dayISO(-150), 'size' => '780 KB'],
            ['id' => 'doc-5-1', 'caseId' => 'proc-5', 'name' => 'Certidão de casamento.pdf', 'date' => self::dayISO(-120), 'size' => '420 KB'],
            ['id' => 'doc-5-2', 'caseId' => 'proc-5', 'name' => 'Relação de bens.xlsx', 'date' => self::dayISO(-119), 'size' => '210 KB'],
            ['id' => 'doc-8-1', 'caseId' => 'proc-8', 'name' => 'Auto de infração.pdf', 'date' => self::dayISO(-76), 'size' => '1,3 MB'],
            ['id' => 'doc-8-2', 'caseId' => 'proc-8', 'name' => 'Decisão liminar.pdf', 'date' => self::dayISO(-50), 'size' => '560 KB'],
            ['id' => 'doc-16-1', 'caseId' => 'proc-16', 'name' => 'Primeiras declarações.pdf', 'date' => self::dayISO(-9), 'size' => '1,5 MB'],
            ['id' => 'doc-22-1', 'caseId' => 'proc-22', 'name' => 'Sentença.pdf', 'date' => self::dayISO(-120), 'size' => '890 KB'],
            ['id' => 'doc-22-2', 'caseId' => 'proc-22', 'name' => 'Razões de apelação.pdf', 'date' => self::dayISO(-100), 'size' => '1,2 MB'],
        ];
    }
}
