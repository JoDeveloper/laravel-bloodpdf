<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F757 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l3 = 0;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$l0 = ($l0 + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = (((int)(($l1 === 0))) === 0);
if ($t1) { break 1; }
$l3 = 1;
break 3;
} while (false);
do {
$t2 = __loadI64($l2 + 264);
$t3 = __loadI32($l0);
$l4 = $t3;
$t4 = !__ltu64($l4, $t2);
if ($t4) { break 1; }
$t5 = __loadI32($l2 + 256);
$t6 = __loadI328U((((($t5 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + 3084) & 0xFFFFFFFF));
$t7 = ($t6 !== 2);
if ($t7) { break 3; }
} while (false);
$l1 = __add64($l1, -1);
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l3;
}
}
