<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1801 {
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
$l4 = __add64($l4, 1);
do {
$t1 = __loadI32($l2);
$l6 = $t1;
$t2 = ((($l6 + 4294959002) & 0xFFFFFFFF) > 2);
if ($t2) { break 1; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t3 = $l3;
if ($t3) { continue 3; }
F38::run(1063191947, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t4 = ($l6 !== 8297);
if ($t4) { break 1; }
do {
$t5 = ($l3 === 0);
if ($t5) { break 1; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
continue 4;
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
$t8 = F1529::run($l6);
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
