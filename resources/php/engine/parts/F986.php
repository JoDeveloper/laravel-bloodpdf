<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F986 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = F152::run(0.001, $l5);
$l7 = $t0;
do {
do {
do {
$t1 = __loadI328U($l1 + 48);
$l8 = $t1;
$t2 = $l8;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 1; } elseif ($t2 === 3) { break 2; } else { break 3; }
} while (false);
$l3 = __fdiv($l3, $l7);
$t3 = F152::run(0.001, $l4);
$l2 = __fdiv($l2, $t3);
do {
do {
$t4 = ($l8 !== 1);
if ($t4) { break 1; }
$t5 = F152::run($l2, $l3);
$l3 = $t5;
break 2;
} while (false);
$t6 = F157::run($l2, $l3);
$l3 = $t6;
} while (false);
$l5 = $l5 * $l3;
$l4 = $l4 * $l3;
break 2;
} while (false);
$l7 = __fdiv($l4, $l7);
F511::run(($l6 + 16) & 0xFFFFFFFF, $l1, $l2);
$t7 = __loadF64($l6 + 24);
$l2 = $t7;
F511::run($l6, ($l1 + 24) & 0xFFFFFFFF, $l3);
$t8 = __loadI64($l6 + 8);
$l9 = $t8;
$t9 = __loadI64($l6);
$l10 = $t9;
do {
do {
$t10 = __loadI64($l6 + 16);
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
$t12 = (((int)(($l10 === 0))) === 0);
if ($t12) { break 2; }
$t13 = F152::run($l7, 0.001);
$l5 = __fdiv($l2, $t13);
$l4 = $l2;
break 3;
} while (false);
$t14 = ($l10 !== 1);
if ($t14) { break 2; }
$l5 = \unpack('e', \pack('q', $l9))[1];
$l4 = $l7 * $l5;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', $l9))[1];
$l4 = $l2;
} while (false);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l4);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
