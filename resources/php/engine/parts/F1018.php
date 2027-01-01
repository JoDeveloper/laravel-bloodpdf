<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1018 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = 0;
$l4 = 0;
$l5 = $l2 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l0 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l1 !== $l4);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
do {
do {
do {
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$t2 = ((($l6 + 4294959002) & 0xFFFFFFFF) < 3);
if ($t2) { break 1; }
$t3 = ($l6 !== 8297);
if ($t3) { break 3; }
$t4 = ($l3 === 0);
if ($t4) { break 2; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
continue 5;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t5 = $l3;
if ($t5) { continue 4; }
F45::run(1063191947, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
$t6 = ($l5 === 0);
if ($t6) { continue 3; }
break 4;
} while (false);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t7 = $l3;
if ($t7) { continue 1; }
break;
}
$l3 = 255;
$t8 = F1019::run($l6);
$l2 = $t8 & 255;
$t9 = ($l2 === 1);
if ($t9) { break 2; }
$l3 = 0;
$t10 = (($l2 & 30) !== 2);
if ($t10) { continue 1; }
break;
}
$s0 = 1;
return $s0;
} while (false);
return $l3;
}
}
