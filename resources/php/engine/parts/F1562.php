<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1562 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
$l1 = __fdiv($l1, (0.9642956764295677));
$t0 = (((int)(($l1 > (0.008856451679035631)))) === 0);
if ($t0) { break 1; }
$t1 = F1553::run($l1);
$l1 = $t1;
break 2;
} while (false);
$l1 = __fdiv((($l1 * (903.2962962962963)) + (16.0)), (116.0));
} while (false);
$l3 = __fdiv($l3, (0.8251046025104602));
do {
do {
$t2 = (((int)(($l2 > (0.008856451679035631)))) === 0);
if ($t2) { break 1; }
$t3 = F1553::run($l2);
$l2 = $t3;
break 2;
} while (false);
$l2 = __fdiv((($l2 * (903.2962962962963)) + (16.0)), (116.0));
} while (false);
do {
do {
$t4 = (((int)(($l3 > (0.008856451679035631)))) === 0);
if ($t4) { break 1; }
$t5 = F1553::run($l3);
$l3 = $t5;
break 2;
} while (false);
$l3 = __fdiv((($l3 * (903.2962962962963)) + (16.0)), (116.0));
} while (false);
__storeF64($l0 + 16, ($l2 - $l3) * (200.0));
__storeF64($l0 + 8, ($l1 - $l2) * (500.0));
__storeF64($l0, ($l2 * (116.0)) + (-16.0));
}
}
