<?php
    $_quantidade=2;
    $_produto=4500.00;
    $_desconto=250.00;

    $_subtotal= $_quantidade * $_produto;
    $_total = $_subtotal - $_desconto;

    echo "---RESUMO DA COMPRA --- <br> Subtotal:R$ $_subtotal <br> Total a pagar:R$ $_total"
?>