<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1579 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l1 !== $l2);
if ($t0) { break 1; }
$l2 = $l1;
break 3;
} while (false);
$l2 = __add64($l2, 1);
$t1 = __loadF64($l0);
$l3 = $t1;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$t2 = (((int)(((\abs($l3)) > (0.001)))) === 0);
if ($t2) { continue 1; }
break;
}
$l2 = __add64($l2, -1);
} while (false);
return (int)(__ltu64($l2, $l1));
}
}
