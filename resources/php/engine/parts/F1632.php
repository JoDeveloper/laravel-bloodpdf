<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1632 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = ((($l1 + 4294967264) & 0xFFFFFFFF) < 95);
if ($t0) { break 1; }
$t1 = ((($l1 + 4294967136) & 0xFFFFFFFF) < 96);
if ($t1) { break 1; }
$l2 = 42;
$t2 = ($l1 === 10004);
if ($t2) { break 2; }
$l2 = 63;
$t3 = ($l1 > 65535);
if ($t3) { break 2; }
$l3 = 4294967295;
$l4 = 1221424;
$l5 = 35;
$l6 = $l1 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l5 === 0);
if ($t4) { break 3; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l3 = ($l3 + 1) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t5;
$l4 = ($l4 + 2) & 0xFFFFFFFF;
$t6 = ($l1 !== $l6);
if ($t6) { continue 1; }
break;
}
$t7 = __loadI328U((($l3 + 1221494) & 0xFFFFFFFF));
$l1 = $t7;
} while (false);
do {
do {
do {
$l4 = $l1 & 255;
$t8 = ((($l4 + 4294967256) & 0xFFFFFFFF) < 2);
if ($t8) { break 1; }
$t9 = ($l4 === 92);
if ($t9) { break 1; }
$t10 = (((($l1 + 4294967169) & 0xFFFFFFFF) & 255) < 161);
if ($t10) { break 2; }
break 3;
} while (false);
F99::run($l0, 92);
break 2;
} while (false);
F99::run($l0, 92);
F99::run($l0, (($l1 & 192) >> (6 & 31)) | 48);
F99::run($l0, (($l1 >> (3 & 31)) & 7) | 48);
$l2 = ($l1 & 7) | 48;
break 2;
} while (false);
$l2 = $l1;
} while (false);
F99::run($l0, $l2);
}
}
