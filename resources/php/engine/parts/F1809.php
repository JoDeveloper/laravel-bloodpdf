<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1809 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
do {
if (($addr = $l0 + 3098) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t0;
$t1 = $l1;
if ($t1) { break 1; }
if (($addr = $l0 + 3052) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t2;
$l1 = (($l1 === 3)) ? 4 : $l1;
break 2;
} while (false);
$l1 = ((__shru64(1131406071955460, ((($l1 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = F1014::run($l1, $t3);
return $t4;
}
}
