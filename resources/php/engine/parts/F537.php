<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F537 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l4 = ($l0 + 464) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l0 = 4294967295;
do {
do {
$t0 = ($l3 === 4294967295);
if ($t0) { break 1; }
$t1 = !__ltu64($l3, $l2);
if ($t1) { break 1; }
$t2 = F557::run($l4, $l3);
$t3 = (($t2 & 1) === 0);
if ($t3) { break 2; }
$l0 = $l3;
} while (false);
$s0 = $l0;
return $s0;
} while (false);
$t4 = __loadI32((($l1 + (__mul32($l3, 28))) & 0xFFFFFFFF));
$l3 = $t4;
continue 1;
}
return $s0;
}
}
