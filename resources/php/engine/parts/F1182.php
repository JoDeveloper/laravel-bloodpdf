<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1182 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = __loadI64($l0 + 16);
$l1 = $t0;
$t1 = __loadI64($l0 + 8);
$l2 = __add64(((($l1 < -6917529027641081856)) ? ((__shru64($l1, 56)) & 31) : $t1), -5);
$t2 = __ltu64(3, $l2);
if ($t2) { break 1; }
$t3 = __loadI32($l0);
$l3 = $t3;
do {
do {
do {
$t4 = ($l2 & 0xFFFFFFFF);
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 3; } elseif ($t4 === 2) { break 4; } elseif ($t4 === 3) { break 2; } else { break 1; }
} while (false);
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$t5 = __loadI6432U((($l0 + 1) & 0xFFFFFFFF));
$t6 = __loadI6432U($l0);
$l1 = ($t5 << (32 & 63)) | $t6;
$s0 = ((int)(($l1 === 8243122671814206829))) | ((int)(($l1 === 8391737100393803369)));
return $s0;
} while (false);
$t7 = __loadI64(((($l1 < -6917529027641081856)) ? $l0 : $l3));
$l1 = $t7;
$s0 = ((int)(($l1 === 7018141357218227572))) | ((int)(($l1 === 8319104478719472240)));
return $s0;
} while (false);
$l4 = 1;
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$t8 = __loadI6432U((($l0 + 2) & 0xFFFFFFFF));
$t9 = __loadI6432U($l0);
$t10 = ((($t8 << (32 & 63)) | $t9) === 8386658447326471539);
if ($t10) { break 2; }
} while (false);
$l4 = 0;
} while (false);
return $l4;
}
}
