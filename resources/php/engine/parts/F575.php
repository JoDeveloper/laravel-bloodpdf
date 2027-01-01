<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F575 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = __loadI64($l0 + 40);
$l3 = $t0;
$l4 = 0;
$l5 = 4294967192;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = ($l3 !== $l4);
if ($t1) { break 1; }
$l4 = $l3;
break 3;
} while (false);
$l4 = __add64($l4, 1);
$t2 = __loadI32($l0 + 32);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$t3 = F718::run(($t2 + $l5) & 0xFFFFFFFF, $l1, $l2, 0);
$t4 = (($t3 & 1) === 0);
if ($t4) { continue 1; }
break;
}
$l4 = __add64($l4, -1);
} while (false);
return (int)(__ltu64($l4, $l3));
}
}
