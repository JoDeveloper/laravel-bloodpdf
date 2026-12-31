<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1149 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$l4 = __sub64($l2, $l1);
$t0 = __ltu64($l2, $l4);
if ($t0) { break 1; }
$l5 = 0;
do {
$l4 = __add64($l4, -5);
$t1 = __ltu64(13, $l4);
if ($t1) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$t2 = ($l4 & 0xFFFFFFFF);
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 8; } elseif ($t2 === 2) { break 8; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 4; } elseif ($t2 === 5) { break 5; } elseif ($t2 === 6) { break 8; } elseif ($t2 === 7) { break 6; } elseif ($t2 === 8) { break 1; } elseif ($t2 === 9) { break 8; } elseif ($t2 === 10) { break 8; } elseif ($t2 === 11) { break 8; } elseif ($t2 === 12) { break 8; } elseif ($t2 === 13) { break 7; } else { break 2; }
} while (false);
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, 13);
$l5 = 0;
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, 269562);
do {
$t3 = F1914::run($l0, $l1, $l2, ($l3 + 56) & 0xFFFFFFFF);
$t4 = $t3 & 1;
if ($t4) { break 1; }
__storeI64($l3 + 48, 0);
__storeI64($l3 + 40, 13);
__storeI32($l3 + 36, 0);
__storeI32($l3 + 32, 267823);
$t5 = F1914::run($l0, $l1, $l2, ($l3 + 32) & 0xFFFFFFFF);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 8; }
} while (false);
$l5 = 3;
break 7;
} while (false);
__storeI64($l3 + 216, 0);
__storeI64($l3 + 208, 5);
__storeI32($l3 + 200, 269579);
__storeI32($l3 + 204, 0);
$t7 = F1914::run($l0, $l1, $l2, ($l3 + 200) & 0xFFFFFFFF);
$l5 = ($t7 & 1) ? 2 : 0;
break 6;
} while (false);
__storeI64($l3 + 192, 0);
__storeI64($l3 + 184, 8);
__storeI32($l3 + 176, 269576);
__storeI32($l3 + 180, 0);
$t8 = F1914::run($l0, $l1, $l2, ($l3 + 176) & 0xFFFFFFFF);
$l5 = ($t8 & 1) ? 2 : 0;
break 5;
} while (false);
__storeI64($l3 + 168, 0);
__storeI64($l3 + 160, 9);
__storeI32($l3 + 156, 0);
__storeI32($l3 + 152, 271485);
$l5 = 1;
$t9 = F1914::run($l0, $l1, $l2, ($l3 + 152) & 0xFFFFFFFF);
$t10 = $t9 & 1;
if ($t10) { break 4; }
__storeI64($l3 + 144, 0);
__storeI64($l3 + 136, 9);
__storeI32($l3 + 128, 268741);
__storeI32($l3 + 132, 0);
$t11 = F1914::run($l0, $l1, $l2, ($l3 + 128) & 0xFFFFFFFF);
$l5 = ($t11 & 1) ? 3 : 0;
break 4;
} while (false);
__storeI64($l3 + 120, 0);
__storeI64($l3 + 112, 10);
__storeI32($l3 + 104, 269565);
__storeI32($l3 + 108, 0);
$t12 = F1914::run($l0, $l1, $l2, ($l3 + 104) & 0xFFFFFFFF);
$l5 = ($t12 & 1) ? 3 : 0;
break 3;
} while (false);
__storeI64($l3 + 96, 0);
__storeI64($l3 + 88, 12);
__storeI32($l3 + 84, 0);
__storeI32($l3 + 80, 271482);
$t13 = F1914::run($l0, $l1, $l2, ($l3 + 80) & 0xFFFFFFFF);
$l5 = $t13 & 1;
break 2;
} while (false);
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 18);
__storeI32($l3 + 8, 263946);
__storeI32($l3 + 12, 0);
$t14 = F1914::run($l0, $l1, $l2, ($l3 + 8) & 0xFFFFFFFF);
$l5 = ($t14 & 1) ? 3 : 0;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 224) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
} while (false);
F38::run(1496789287, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
