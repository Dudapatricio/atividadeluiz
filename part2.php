<?php
class BoletoBancoBrasil extends BoletoAbstrato {
public function gerarCodigoBarras(): string {
$valorFormatado = str_replace('.', '', number_format($this->valor, 2, '.', ''));
$data = (new DateTime($this->dataVencimento))->format("Ymd");
return "001" . $valorFormatado . $data;
}
public function validar(): bool {
$hoje = new DateTime();
$dataVenc = new DateTime($this->dataVencimento);
return $this->valor > 0 && $dataVenc > $hoje;
}
protected function renderizarHtml(): string {
return "<div>Boleto BB - R$ {$this->valor} - Venc: {$this->dataVencimento}</div>";
}
protected function renderizarPdf(): string {
return "[PDF] Boleto BB - R$ {$this->valor} - Venc: {$this->dataVencimento}";
}
}