<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F150 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$t0 = F934::run(($l1 + 1464) & 0xFFFFFFFF, $l2);
$t1 = F1850::run($t0);
$l3 = $t1;
$t2 = F934::run(($l1 + 1488) & 0xFFFFFFFF, $l2);
$t3 = F1850::run($t2);
$l4 = $t3;
$t4 = F934::run(($l1 + 1512) & 0xFFFFFFFF, $l2);
$t5 = F1850::run($t4);
$l5 = $t5;
$t6 = F934::run(($l1 + 1536) & 0xFFFFFFFF, $l2);
$t7 = F1850::run($t6);
__storeF64($l0 + 24, $t7);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l4);
__storeF64($l0, $l3);
}
}
