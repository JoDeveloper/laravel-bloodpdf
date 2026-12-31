<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2026 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = 0;
do {
$l2 = $l0 & 65535;
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = (($l0 & 68719411200) === 0);
if ($t1) { break 1; }
$t2 = __loadI32(0 + 436032);
$t3 = ($t2 !== 2);
if ($t3) { break 1; }
$t4 = __loadI64(0 + 436048);
$t5 = !__ltu64($l2, $t4);
if ($t5) { break 1; }
$t6 = __loadI64(0 + 436040);
$l1 = __add64($t6, ($l2 << (6 & 63)));
} while (false);
return $l1;
}
}
