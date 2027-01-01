<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2226 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = F1477::run($l2);
$l4 = $t0;
$t1 = F1477::run($l3);
$l5 = $t1;
do {
do {
do {
if (($addr = $l0 + 55) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
F98::run($l1, 1093623, 8);
F2066::run($l1, $l4);
F99::run($l1, 32);
F2066::run($l1, $l5);
F98::run($l1, 1094062, 4);
__storeI328($l0 + 55, 1);
break 2;
} while (false);
do {
do {
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
$t5 = ($l4 === $l6);
if ($t5) { break 1; }
do {
$t6 = (int)(($l4 < $l6));
$l6 = (\is_int($v64 = $l4 - $l6) ? $v64 : __sub64($l4, $l6));
$t7 = $t6 ^ ((int)(($l6 < 0)));
if ($t7) { break 1; }
F2066::run($l1, $l6);
F99::run($l1, 32);
break 3;
} while (false);
F45::run(1955161129, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F98::run($l1, 1093898, 2);
} while (false);
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
$t9 = (int)(($l5 < $l6));
$l6 = (\is_int($v64 = $l5 - $l6) ? $v64 : __sub64($l5, $l6));
$t10 = ($t9 !== ((int)(($l6 < 0))));
if ($t10) { break 2; }
F2066::run($l1, $l6);
F716::run($l1, 174347296);
} while (false);
__storeI64($l0 + 40, $l5);
__storeI64($l0 + 32, $l4);
return;
} while (false);
F45::run(1955161129, 52);
throw new \RuntimeException('wasm trap: unreachable');
}
}
