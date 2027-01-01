<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1308 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
do {
$t0 = ($l1 !== 9);
if ($t0) { break 1; }
$t1 = F1308::run($l0, 32);
$l1 = $t1;
$t2 = (($l1 & 65535) >= 16384);
if ($t2) { break 2; }
$l3 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
break 5;
} while (false);
$l3 = 0;
$t3 = ($l1 < 32);
if ($t3) { break 4; }
$t4 = F82::run($l1);
$t5 = $t4 & 1;
if ($t5) { break 4; }
$l4 = 0;
$l3 = 600;
do {
do {
do {
do {
do {
do {
do {
do {
$t6 = $l0 & 255;
if ($t6 === 0) { break 8; } elseif ($t6 === 1) { break 1; } elseif ($t6 === 2) { break 8; } elseif ($t6 === 3) { break 1; } elseif ($t6 === 4) { break 4; } elseif ($t6 === 5) { break 5; } elseif ($t6 === 6) { break 6; } elseif ($t6 === 7) { break 7; } elseif ($t6 === 8) { break 12; } elseif ($t6 === 9) { break 12; } elseif ($t6 === 10) { break 12; } elseif ($t6 === 11) { break 12; } elseif ($t6 === 12) { break 2; } elseif ($t6 === 13) { break 3; } else { break 7; }
} while (false);
$l4 = 1;
break 7;
} while (false);
$l3 = (($l1 === 32)) ? 250 : 556;
break 10;
} while (false);
$l3 = (($l1 === 32)) ? 278 : 788;
break 9;
} while (false);
$l4 = 2;
break 4;
} while (false);
$l4 = 3;
break 3;
} while (false);
$l4 = 4;
break 2;
} while (false);
$l4 = 5;
} while (false);
F1330::run($l2, $l1);
do {
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
$t8 = (($l5 & 255) === 1);
if ($t8) { break 1; }
$l3 = 39;
do {
do {
do {
do {
do {
do {
do {
$t9 = ($l1 + 4294967010) & 0xFFFFFFFF;
if ($t9 === 0) { break 11; } elseif ($t9 === 1) { break 2; } else { break 1; }
} while (false);
do {
$t10 = ($l1 + 4294966992) & 0xFFFFFFFF;
if ($t10 === 0) { break 3; } elseif ($t10 === 1) { break 4; } else { break 1; }
} while (false);
$t11 = ($l1 + 4294966946) & 0xFFFFFFFF;
if ($t11 === 0) { break 4; } elseif ($t11 === 1) { break 5; } else { break 6; }
} while (false);
$l3 = 71;
break 9;
} while (false);
$l3 = 41;
break 8;
} while (false);
$l3 = 73;
break 7;
} while (false);
$l3 = 51;
break 6;
} while (false);
$l3 = 83;
break 5;
} while (false);
$t12 = ($l1 === 8378);
if ($t12) { break 3; }
$l3 = 31;
break 4;
} while (false);
$l1 = ((($l5 & 0xFFFFFFFF)) >> (8 & 31)) & 255;
$l3 = ($l1 + 4294967264) & 0xFFFFFFFF;
$l3 = (($l3 > $l1)) ? 0 : $l3;
break 3;
} while (false);
F45::run(952456565, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 23;
} while (false);
do {
$t13 = __loadI328U(((((((($l4 * 224) & 0xFFFFFFFF)) + $l3) & 0xFFFFFFFF) + 1225968) & 0xFFFFFFFF));
$l1 = $t13;
$t14 = ($l1 >= 70);
if ($t14) { break 1; }
$t15 = __loadI3216U((((($l1 << (1 & 31)) & 0xFFFFFFFF) + 1227312) & 0xFFFFFFFF));
$l3 = $t15;
break 2;
} while (false);
F48::run(952456565, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}
}
