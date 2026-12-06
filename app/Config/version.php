<?php
/**
 * Versão do build do cliente.
 *
 * Este ficheiro acompanha o pacote e é CARIMBADO automaticamente pelo build de
 * release:
 *
 *     php scratch/build_client_release.php --version=Alpha-1.8.6.7
 *
 * É a fonte de verdade da "versão instalada" quando ainda não houve nenhuma
 * atualização aplicada pelo updater (isto é, quando não existe
 * app/storage/client_update.json) — caso contrário o admin mostrava 0.0.0.
 *
 * Formato recomendado: a própria tag da release (ex.: 'Alpha 1.8.6.7').
 */
return 'Alpha 1.8.8';
