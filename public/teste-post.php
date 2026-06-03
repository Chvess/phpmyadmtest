<?php
$dados = ['id' => 3]; // <-- mesmo id

$ch = curl_init('http://localhost/atendelab/public/?controller=usuarios&action=excluir');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($dados));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
echo '<pre>' . curl_exec($ch) . '</pre>';
curl_close($ch);