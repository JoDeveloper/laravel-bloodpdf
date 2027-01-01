<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3126 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI32($l0);
$t1 = __loadI64($l0 + 8);
$t2 = __loadI64($l0 + 16);
F326::run($t0, $t1, $t2);
$t3 = __loadI32($l0 + 24);
$t4 = __loadI64($l0 + 32);
$t5 = __loadI64($l0 + 40);
F326::run($t3, $t4, $t5);
$t6 = __loadI32($l0 + 48);
$t7 = __loadI64($l0 + 56);
$t8 = __loadI64($l0 + 64);
F326::run($t6, $t7, $t8);
$t9 = __loadI32($l0 + 72);
$t10 = __loadI64($l0 + 80);
$t11 = __loadI64($l0 + 88);
F438::run($t9, $t10, $t11);
$t12 = __loadI32($l0 + 96);
$t13 = __loadI64($l0 + 104);
$t14 = __loadI64($l0 + 112);
F438::run($t12, $t13, $t14);
F2924::run(($l0 + 120) & 0xFFFFFFFF);
F2924::run(($l0 + 144) & 0xFFFFFFFF);
}
}
