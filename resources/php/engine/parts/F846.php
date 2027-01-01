<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F846 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$t0 = __loadI32($l1);
$t1 = __loadI64($l1 + 16);
$l4 = $t1;
$l5 = (int)(($l4 < -6917529027641081856));
$t2 = __loadI64($l1 + 8);
F98::run($l0, ($l5) ? $l1 : $t0, ($l5) ? ((__shru64($l4, 56)) & 31) : $t2);
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === $l4);
if ($t3) { break 2; }
do {
$t4 = ($l4 === 0);
if ($t4) { break 1; }
F99::run($l0, 32);
} while (false);
$t5 = __loadI32($l2);
F1775::run($l0, $t5);
$l4 = __add64($l4, 1);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F99::run($l0, 93);
}
}
