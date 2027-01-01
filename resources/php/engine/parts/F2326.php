<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2326 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 0;
do {
$t0 = ($l0 === 4294967295);
if ($t0) { break 1; }
$t1 = !__ltu64($l0, $l2);
if ($t1) { break 1; }
$l3 = 1;
$l0 = ($l1 + (__mul32($l0, 696))) & 0xFFFFFFFF;
$t2 = __loadI32($l0 + 656);
$t3 = ($t2 !== 2294967296);
if ($t3) { break 1; }
$t4 = __loadI328U($l0 + 648);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = __loadI64((($l0 + 248) & 0xFFFFFFFF));
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
$t8 = __loadI64((($l0 + 200) & 0xFFFFFFFF));
$t9 = ($t8 !== 0);
if ($t9) { break 1; }
$t10 = __loadI64((($l0 + 464) & 0xFFFFFFFF));
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
$t12 = __loadI64((($l0 + 488) & 0xFFFFFFFF));
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
$t14 = __loadI328U($l0 + 691);
$t15 = $t14;
if ($t15) { break 1; }
$t16 = __loadF64($l0 + 584);
$t17 = ($t16 > (0.5));
if ($t17) { break 1; }
$t18 = __loadF64($l0 + 600);
$t19 = ($t18 > (0.5));
if ($t19) { break 1; }
$l3 = 0;
} while (false);
return $l3;
}
}
