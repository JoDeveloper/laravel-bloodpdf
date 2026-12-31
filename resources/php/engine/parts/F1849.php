<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1849 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0.001;
do {
$l8 = \unpack('q', \pack('e', $l5))[1];
$l9 = ((int)(($l5 < (0.001)))) | ((int)(__ltu64(9218868437227405312, ($l8 & 9223372036854775807))));
$t0 = $l9;
if ($t0) { break 1; }
$l7 = (($l5 > (0.001))) ? $l5 : (\unpack('e', \pack('q', ($l8 & 4562254508917369340)))[1]);
} while (false);
do {
do {
do {
$t1 = __loadI328U($l1 + 48);
$l10 = $t1;
$t2 = $l10;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 1; } elseif ($t2 === 3) { break 2; } else { break 3; }
} while (false);
$l11 = 0.001;
$l7 = 0.001;
do {
$t3 = ($l4 < (0.001));
if ($t3) { break 1; }
$l7 = 0.001;
$l12 = \unpack('q', \pack('e', $l4))[1];
$t4 = __ltu64(9218868437227405312, ($l12 & 9223372036854775807));
if ($t4) { break 1; }
$l7 = (($l4 > (0.001))) ? $l4 : (\unpack('e', \pack('q', ($l12 & 4562254508917369340)))[1]);
} while (false);
do {
$t5 = $l9;
if ($t5) { break 1; }
$l11 = (($l5 > (0.001))) ? $l5 : (\unpack('e', \pack('q', ($l8 & 4562254508917369340)))[1]);
} while (false);
$l2 = __fdiv($l2, $l7);
$l3 = __fdiv($l3, $l11);
do {
do {
$t6 = ($l10 !== 1);
if ($t6) { break 1; }
$t7 = F55::run($l2, $l3);
$l3 = $t7;
break 2;
} while (false);
$t8 = F54::run($l2, $l3);
$l3 = $t8;
} while (false);
$l5 = $l5 * $l3;
$l4 = $l4 * $l3;
break 2;
} while (false);
$l7 = __fdiv($l4, $l7);
F197::run(($l6 + 16) & 0xFFFFFFFF, $l1, $l2);
$t9 = __loadF64($l6 + 24);
$l2 = $t9;
F197::run($l6, ($l1 + 24) & 0xFFFFFFFF, $l3);
$t10 = __loadI64($l6 + 8);
$l12 = $t10;
$t11 = __loadI64($l6);
$l8 = $t11;
do {
do {
do {
do {
$t12 = __loadI64($l6 + 16);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$t14 = (((int)(($l8 === 0))) === 0);
if ($t14) { break 2; }
$l5 = 0.001;
$l8 = \unpack('q', \pack('e', $l7))[1];
$t15 = __ltu64(9218868437227405312, ($l8 & 9223372036854775807));
if ($t15) { break 4; }
$t16 = (((int)(($l7 > (0.001)))) === 0);
if ($t16) { break 3; }
$l5 = $l7;
break 4;
} while (false);
$t17 = ($l8 !== 1);
if ($t17) { break 4; }
$l5 = \unpack('e', \pack('q', $l12))[1];
$l4 = $l7 * $l5;
break 4;
} while (false);
$l5 = \unpack('e', \pack('q', $l12))[1];
$l4 = $l2;
break 3;
} while (false);
$l5 = (($l7 < (0.001))) ? (0.001) : (\unpack('e', \pack('q', ($l8 & 4562254508917369340)))[1]);
} while (false);
$l5 = __fdiv($l2, $l5);
$l4 = $l2;
} while (false);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l4);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
