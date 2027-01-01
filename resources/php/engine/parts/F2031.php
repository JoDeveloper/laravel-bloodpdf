<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2031 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$t0 = __loadI64($l1 + 16);
$l4 = $t0;
$t1 = __loadI64($l1 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l4 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t1;
$t2 = __loadI32($l1);
$l2 = __mul64($l3, $l2);
$l1 = ((($l5) ? $l1 : $t2) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === 0);
if ($t3) { break 2; }
$t4 = !__ltu64($l2, $l4);
if ($t4) { break 3; }
$t5 = __loadI328U($l1);
F99::run($l0, $t5);
$l3 = __add64($l3, -1);
$l2 = __add64($l2, 1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return;
} while (false);
F48::run(2104498385, 9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
