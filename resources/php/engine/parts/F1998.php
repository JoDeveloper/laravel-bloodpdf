<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1998 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2001::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l2, $l3);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2003::run($l4, $t0, $t1, $t2);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t3;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
do {
do {
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = __fdiv($t5, (0.9642956764295677));
$t6 = (((int)(($l1 > (0.008856451679035631)))) === 0);
if ($t6) { break 1; }
$t7 = F1661::run($l1);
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
$t9 = F1661::run($l3);
$l3 = $t9;
break 2;
} while (false);
$l3 = __fdiv((($l3 * (903.2962962962963)) + (16.0)), (116.0));
} while (false);
do {
do {
$t10 = (((int)(($l2 > (0.008856451679035631)))) === 0);
if ($t10) { break 1; }
$t11 = F1661::run($l2);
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
