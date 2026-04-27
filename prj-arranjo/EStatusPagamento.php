<?php

enum EStatusPagamento: string {
    case PAGO = 'PAGO';
    case PENDENTE = 'PENDENTE';
    case ATRASADO = 'ATRASADO';
}