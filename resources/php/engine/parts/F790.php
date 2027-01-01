<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F790 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1;
$t2 = !(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI328U((((($t3 + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3071) & 0xFFFFFFFF));
$t5 = $t4;
if ($t5) { break 1; }
$s0 = 0;
return $s0;
} while (false);
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t6;
$l4 = INF;
$l5 = 0.0;
$l6 = 0;
$l7 = INF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ((__mul32((($l6 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l3 === $l6);
if ($t7) { break 2; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
$l9 = ($l8 + $l2) & 0xFFFFFFFF;
$l10 = ($l2 + 104) & 0xFFFFFFFF;
$l2 = $l10;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = F791::run($t9, $l1);
$t11 = $t10 & 1;
if ($t11) { continue 1; }
break;
}
do {
$l2 = ((($l8 + $l10) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t12;
$t13 = (((int)(($l11 < $l4))) === 0);
if ($t13) { break 1; }
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $l11 + $t14;
$l4 = $l11;
} while (false);
$t15 = ($l5 > $l11);
if ($t15) { continue 2; }
$t16 = ($l11 != $l11);
if ($t16) { continue 2; }
$l5 = (($l5 == $l11)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1]) : $l11;
continue 2;
} while (false);
break;
}
$s0 = (int)(($l5 >= ($l7 + (-1.0))));
return $s0;
} while (false);
F48::run(698144308, 3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
