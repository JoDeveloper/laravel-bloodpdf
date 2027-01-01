<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1961 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1964::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l2, $l3);
$t0 = __loadF64($l4 + 24);
$t1 = __loadF64($l4 + 32);
$t2 = __loadF64($l4 + 40);
F1966::run($l4, $t0, $t1, $t2);
$t3 = __loadF64($l4 + 16);
$l2 = $t3;
$t4 = __loadF64($l4 + 8);
$l3 = $t4;
do {
do {
$t5 = __loadF64($l4);
$l1 = __fdiv($t5, (0.9642956764295677));
$t6 = (((int)(($l1 > (0.008856451679035631)))) === 0);
if ($t6) { break 1; }
$t7 = F1621::run($l1);
$l1 = $t7;
break 2;
} while (false);
$l1 = __fdiv((($l1 * (903.2962962962963)) + (16.0)), (116.0));
} while (false);
$l2 = __fdiv($l2, (0.8251046025104602));
do {
do {
$t8 = (((int)(($l3 > (0.008856451679035631)))) === 0);
if ($t8) { break 1; }
$t9 = F1621::run($l3);
$l3 = $t9;
break 2;
} while (false);
$l3 = __fdiv((($l3 * (903.2962962962963)) + (16.0)), (116.0));
} while (false);
do {
do {
$t10 = (((int)(($l2 > (0.008856451679035631)))) === 0);
if ($t10) { break 1; }
$t11 = F1621::run($l2);
$l2 = $t11;
break 2;
} while (false);
$l2 = __fdiv((($l2 * (903.2962962962963)) + (16.0)), (116.0));
} while (false);
__storeF64($l0 + 16, ($l3 - $l2) * (200.0));
__storeF64($l0 + 8, ($l1 - $l3) * (500.0));
__storeF64($l0, ($l3 * (116.0)) + (-16.0));
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
