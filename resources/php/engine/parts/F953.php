<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F953 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$t0 = __loadI64($l1 + 16);
$l2 = $t0;
$t1 = __loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t1;
$t2 = __loadI32($l1);
$l1 = ($l3) ? $l1 : $t2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
do {
do {
do {
do {
do {
do {
do {
do {
$t4 = __loadI328U($l1);
$l3 = $t4;
$t5 = ($l3 + 4294967262) & 0xFFFFFFFF;
if ($t5 === 0) { break 5; } elseif ($t5 === 1) { break 7; } elseif ($t5 === 2) { break 7; } elseif ($t5 === 3) { break 7; } elseif ($t5 === 4) { break 2; } elseif ($t5 === 5) { break 6; } else { break 1; }
} while (false);
$t6 = ($l3 + 4294967236) & 0xFFFFFFFF;
if ($t6 === 0) { break 2; } elseif ($t6 === 1) { break 6; } elseif ($t6 === 2) { break 3; } else { break 6; }
} while (false);
F98::run($l0, 1076101, 5);
break 6;
} while (false);
F98::run($l0, 1071950, 4);
break 5;
} while (false);
F98::run($l0, 1072189, 4);
break 4;
} while (false);
F98::run($l0, 1071638, 6);
break 3;
} while (false);
F98::run($l0, 1072794, 6);
break 2;
} while (false);
do {
$t7 = ($l3 > 31);
if ($t7) { break 1; }
$t8 = ($l3 > 13);
if ($t8) { break 2; }
$t9 = ((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 9728) === 0);
if ($t9) { break 2; }
} while (false);
F99::run($l0, $l3);
} while (false);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
