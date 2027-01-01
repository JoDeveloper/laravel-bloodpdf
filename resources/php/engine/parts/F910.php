<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F910 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
do {
$l2 = $l2 & 255;
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l4 = 0;
$l5 = ($l2 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l0 + (__mul32((($l4 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l1 === $l4);
if ($t1) { break 3; }
do {
do {
do {
do {
$t2 = $l5;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 3; } else { break 4; }
} while (false);
$t3 = __loadI328U((($l2 + 32) & 0xFFFFFFFF));
$t4 = ($t3 === 2);
if ($t4) { break 2; }
break 3;
} while (false);
$t5 = __loadI328U((($l2 + 32) & 0xFFFFFFFF));
$t6 = ($t5 !== 1);
if ($t6) { break 2; }
} while (false);
$l4 = __add64($l4, 1);
$t7 = __loadF64($l2 + 8);
$t8 = __loadF64($l2 + 24);
$t9 = F152::run($l3, $t7 + $t8);
$l3 = $t9;
continue 3;
} while (false);
$l4 = __add64($l4, 1);
$l2 = ($l2 + 40) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
return $l3;
}
}
