<?php
interface BoletoComJurosInterface {public function aplicarJuros(float $taxa): void;
}
class BoletoItau extends BoletoAbstrato implements BoletoComJurosInterface {
public function gerarCodigoBarras(): string {
$valorFormatado = str_replace('.', '', number_format($this->valor, 2, '.', ''));
$data = (new DateTime($this->dataVencimento))->format("Ymd");
return "341" . $valorFormatado . $data; // Código fictício do Itaú
}
public function validar(): bool {
$hoje = new DateTime();
$dataVenc = new DateTime($this->dataVencimento);
return $this->valor > 0 && $dataVenc > $hoje;
}
protected function renderizarHtml(): string {
return "<div>Boleto Itaú - R$ {$this->valor} - Venc: {$this->dataVencimento}</div>";
}
protected function renderizarPdf(): string {
return "[PDF] Boleto Itaú - R$ {$this->valor} - Venc: {$this->dataVencimento}";
}
public function aplicarJuros(float $taxa): void {
$this->valor += $this->valor * ($taxa / 100);
}
}