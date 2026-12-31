<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F897 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = __loadI328U($l0);
$l3 = $t0;
$t1 = __loadI328U($l1);
$t2 = ($l3 !== $t1);
if ($t2) { break 1; }
$l2 = 1;
$t3 = ($l3 !== 6);
if ($t3) { break 1; }
$l2 = 0;
$t4 = __loadI328U($l0 + 1);
$t5 = __loadI328U($l1 + 1);
$t6 = ($t4 !== $t5);
if ($t6) { break 1; }
$t7 = __loadI328U($l0 + 2);
$t8 = __loadI328U($l1 + 2);
$l2 = (int)((($t7 & 255) === $t8));
} while (false);
return $l2;
}
}
