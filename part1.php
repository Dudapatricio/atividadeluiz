<?php

/**
 * Parte 1 – Conceitos (3,0 pontos)
 * 
 * a) A finalidade da BoletoInterface é definir um contrato que todas as classes de boletos devem
 * seguir, garantindo que possuam os métodos gerarCodigoBarras(), validar() e renderizar(). É
 * importante usá-la porque garante padronização, permite polimorfismo e facilita extensibilidade e
 * manutenção.
 * 
 * b) A classe BoletoAbstrato é declarada como abstract porque fornece implementações parciais
 * (como construtor, getters e o método renderizar()) e contém métodos abstratos que obrigam as
 * subclasses a implementarem o comportamento específico. Se não fosse abstrata, poderia ser
 * instanciada diretamente, gerando erros por falta de implementação.
 * 
 * c) A vantagem é o uso do Template Method: o método renderizar() implementa a lógica comum e
 * delega os detalhes para métodos abstratos. Isso promove reuso de código, facilita manutenção e
 * dá flexibilidade para cada banco definir sua própria forma de renderizar.
 */