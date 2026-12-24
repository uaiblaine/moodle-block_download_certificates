<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Brazilian Portuguese language strings for block_download_certificates plugin.
 *
 * @package   block_download_certificates
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accessdenied'] = 'Acesso negado.';
$string['all_groups'] = 'Todos os grupos';
$string['async_can_close'] = 'Você pode fechar esta janela e continuar navegando. O arquivo continuará sendo gerado e estará pronto quando você voltar a esta página.';
$string['async_download'] = 'Baixar';
$string['async_expired'] = 'Este download expirou. Solicite-o novamente.';
$string['async_generating'] = 'Gerando o arquivo ZIP';
$string['async_handed_over'] = 'Seu arquivo ZIP foi enviado ao navegador.';
$string['async_polling_stopped'] = 'O andamento deste download não pode mais ser acompanhado aqui; o arquivo continua sendo preparado. Recarregue a página mais tarde para verificar.';
$string['async_preparing'] = 'Preparando o seu download...';
$string['async_processing'] = 'Processando certificados...';
$string['async_ready'] = 'Seu ZIP está pronto! O download começará automaticamente.';
$string['async_zip_ready'] = 'Um arquivo ZIP de certificados está pronto para download.';
$string['async_zip_ready_label_all'] = 'Seu arquivo ZIP com todos os certificados está pronto para download.';
$string['async_zip_ready_label_cohort'] = 'Seu arquivo ZIP com os certificados da coorte está pronto para download.';
$string['async_zip_ready_label_course'] = 'Seu arquivo ZIP com os certificados do curso está pronto para download.';
$string['async_zip_ready_label_range'] = 'Seu arquivo ZIP com os certificados (período) está pronto para download.';
$string['async_zip_ready_label_user'] = 'Seu arquivo ZIP com os certificados do usuário está pronto para download.';
$string['cachedef_managersummary'] = 'Números do resumo de certificados dos gestores';
$string['cannotcreatezipfile'] = 'Não foi possível criar o arquivo ZIP.';
$string['certificate_list'] = 'Certificados';
$string['certificate_management'] = 'Gerenciamento de certificados';
$string['certificate_summary'] = 'Resumo de certificados';
$string['certificatenotfound'] = 'Certificado não encontrado.';
$string['certificates'] = 'certificados';
$string['choose_cohort'] = 'Escolha uma coorte...';
$string['choose_course'] = '-- Escolha um curso --';
$string['choose_group'] = 'Escolha um grupo';
$string['choose_user'] = 'Escolha um usuário...';
$string['clear_search'] = 'Limpar busca';
$string['cohort_download_help'] = 'Selecione uma coorte para baixar todos os certificados dos seus membros.';
$string['cohortnotselected'] = 'Nenhuma coorte selecionada.';
$string['confirm_download_all'] = 'Tem certeza de que deseja baixar todos os certificados? Isso pode levar algum tempo.';
$string['course_certificate_summary'] = 'Certificados deste curso';
$string['course_download_help'] = 'Selecione um curso para baixar todos os certificados emitidos nele.';
$string['coursenotselected'] = 'Selecione um curso.';
$string['courses'] = 'Cursos';
$string['date_created'] = 'Data de criação';
$string['date_range_help'] = 'Selecione um período para baixar todos os certificados emitidos nele.';
$string['download_all_certificates'] = 'Baixar todos os certificados';
$string['download_all_quick'] = 'Baixar todos';
$string['download_certificate'] = 'Baixar certificado';
$string['download_certificate_of'] = 'Baixar {$a->certificate} de {$a->user}';
$string['download_certificates:addinstance'] = 'Adicionar um novo bloco de download de certificados';
$string['download_certificates:downloadcourse'] = 'Baixar os certificados dos participantes do curso';
$string['download_certificates:manage'] = 'Gerenciar o download de certificados';
$string['download_certificates:myaddinstance'] = 'Adicionar um novo bloco de download de certificados ao Painel';
$string['download_cohort_certificates'] = 'Baixar certificados da coorte';
$string['download_course_certificates'] = 'Baixar certificados do curso';
$string['download_my_certificates'] = 'Baixar meus certificados';
$string['download_named'] = 'Baixar {$a}';
$string['download_range'] = 'Baixar período';
$string['download_user_certificates'] = 'Baixar certificados';
$string['end_date'] = 'Data final';
$string['error_loading_block'] = 'Erro ao carregar os dados de certificados';
$string['event_zip_requested'] = 'Download ZIP de certificados solicitado';
$string['filenotfound'] = 'Arquivo não encontrado.';
$string['invalidaction'] = 'Ação inválida.';
$string['invalidaterange'] = 'Período inválido. Verifique se a data inicial é anterior à data final.';
$string['invalidparameters'] = 'Parâmetros inválidos.';
$string['invalidtype'] = 'Tipo de download inválido.';
$string['loginas_nobackground'] = 'Os downloads em segundo plano não estão disponíveis enquanto você está autenticado como outro usuário dentro de um curso.';
$string['manage_certificates'] = 'Gerenciar certificados';
$string['more_certificates'] = 'E mais {$a}';
$string['my_certificates'] = 'Meus certificados';
$string['my_certificates_count'] = 'Meus certificados';
$string['my_course_certificates_count'] = 'Meus certificados neste curso';
$string['no_certificates_course'] = 'Você ainda não tem nenhum certificado neste curso.';
$string['no_certificates_description'] = 'Não há certificados disponíveis para download no momento.';
$string['no_certificates_found'] = 'Nenhum certificado encontrado';
$string['no_certificates_profile'] = 'Este usuário ainda não tem nenhum certificado.';
$string['no_certificates_user'] = 'Você ainda não tem nenhum certificado.';
$string['no_search_results'] = 'Nenhum certificado encontrado para a sua busca.';
$string['nocertificates'] = 'Nenhum certificado encontrado para baixar.';
$string['nopdf'] = 'Este certificado não tem arquivo PDF.';
$string['pluginname'] = 'Download de certificados';
$string['privacy:metadata:block_download_certificates_tasks'] = 'Os registros dos downloads de arquivos ZIP de certificados solicitados por um usuário.';
$string['privacy:metadata:block_download_certificates_tasks:error'] = 'A mensagem de erro registrada quando o download falhou.';
$string['privacy:metadata:block_download_certificates_tasks:filepath'] = 'Uma coluna das versões upstream, o local no servidor de um arquivo ZIP gerado; este plugin a deixa vazia e a atualização a limpa.';
$string['privacy:metadata:block_download_certificates_tasks:params'] = 'O filtro escolhido para o download, como curso, usuário, coorte ou período.';
$string['privacy:metadata:block_download_certificates_tasks:status'] = 'A situação da solicitação de download.';
$string['privacy:metadata:block_download_certificates_tasks:timecreated'] = 'O momento em que o download foi solicitado.';
$string['privacy:metadata:block_download_certificates_tasks:timemodified'] = 'O momento da última atualização da solicitação de download.';
$string['privacy:metadata:block_download_certificates_tasks:type'] = 'O tipo de download solicitado (todos, curso, usuário, coorte ou período).';
$string['privacy:metadata:block_download_certificates_tasks:userid'] = 'O ID do usuário que solicitou o download.';
$string['privacy:path:requestsabout'] = 'Solicitações dos seus certificados feitas por outra pessoa';
$string['privacy:path:tasks'] = 'Solicitações de download de certificados';
$string['profile_certificates_count'] = 'Certificados deste usuário';
$string['recent_7days'] = 'Últimos 7 dias';
$string['requestfailed'] = 'Não foi possível concluir a solicitação. Tente novamente mais tarde.';
$string['result_count'] = '{$a->first}-{$a->last} de {$a->total} certificados';
$string['rows_per_page'] = 'Certificados por página';
$string['search_certificates'] = 'Buscar certificados';
$string['sourceunavailable'] = 'O plugin de certificados {$a} não está disponível.';
$string['start_date'] = 'Data inicial';
$string['tab_cohort'] = 'Por coorte';
$string['tab_course'] = 'Por curso';
$string['tab_date_range'] = 'Por período';
$string['tab_user'] = 'Por usuário';
$string['task_cleanup_expired'] = 'Limpar tarefas expiradas de download de certificados';
$string['task_generate_zip'] = 'Gerar arquivo ZIP de certificados';
$string['taskerror_erased'] = 'Os dados pessoais do titular destes certificados foram apagados, por isso o download foi removido.';
$string['taskerror_inactiveuser'] = 'A conta que solicitou este download foi excluída ou suspensa.';
$string['taskerror_noaccess'] = 'Os certificados deste download não estão mais disponíveis para a conta que o solicitou.';
$string['taskerror_timeout'] = 'O download demorou demais para ser preparado e foi interrompido.';
$string['taskerror_unexpected'] = 'Não foi possível preparar o download devido a um erro inesperado.';
$string['tasknotfound'] = 'Tarefa de download não encontrada.';
$string['tasknotready'] = 'A tarefa de download ainda não está pronta.';
$string['taskrefsunreadable'] = 'Não foi possível ler a lista de certificados deste download.';
$string['teacher_certificates'] = 'Certificados dos seus alunos';
$string['teacher_no_certificates'] = 'Nenhum certificado encontrado dentro do seu escopo.';
$string['teacher_panel'] = 'Painel do professor';
$string['template'] = 'Modelo';
$string['toomanyforsync'] = 'Esta seleção tem {$a->count} certificados, mais do que os {$a->limit} que podem ser baixados de uma só vez. Use o download em segundo plano.';
$string['toomanytasks'] = 'Você já tem {$a} downloads em segundo plano em preparação ou à sua espera. Baixe-os, ou aguarde que expirem, antes de pedir outro.';
$string['total'] = 'Total';
$string['total_certificates'] = 'Total de certificados';
$string['type'] = 'Tipo';
$string['unknown'] = 'Desconhecido';
$string['user_download_help'] = 'Selecione um usuário para baixar todos os certificados dele em um arquivo ZIP.';
$string['zip_error_line'] = 'Certificado {$a->type} {$a->issueid}: {$a->reason}';
$string['zip_error_outofscope'] = 'não está mais disponível para a conta que solicitou o download';
$string['zip_error_unexpected'] = 'erro inesperado ao adicionar o certificado';
