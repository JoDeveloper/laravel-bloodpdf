<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1183 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
do {
$t0 = __loadI64($l0 + 16);
$l1 = $t0;
$t1 = __loadI64($l0 + 8);
$l2 = __add64(((($l1 < -6917529027641081856)) ? ((__shru64($l1, 56)) & 31) : $t1), -4);
$t2 = __ltu64(4, $l2);
if ($t2) { break 1; }
$t3 = __loadI32($l0);
$l3 = $t3;
do {
do {
do {
do {
$t4 = ($l2 & 0xFFFFFFFF);
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 3; } elseif ($t4 === 3) { break 5; } elseif ($t4 === 4) { break 4; } else { break 1; }
} while (false);
$l4 = 1;
$t5 = __loadI32(((($l1 < -6917529027641081856)) ? $l0 : $l3));
$l0 = $t5;
$t6 = ($l0 === 1635018093);
if ($t6) { break 5; }
$t7 = ($l0 === 1684104552);
if ($t7) { break 5; }
$t8 = ($l0 !== 1802398060);
if ($t8) { break 4; }
break 5;
} while (false);
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$t9 = __loadI6432U((($l0 + 1) & 0xFFFFFFFF));
$t10 = __loadI6432U($l0);
$l1 = ($t9 << (32 & 63)) | $t10;
$s0 = ((int)(($l1 === 7308344291455428980))) | ((int)(($l1 === 7308349836258538611)));
return $s0;
} while (false);
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$t11 = __loadI6432U((($l0 + 2) & 0xFFFFFFFF));
$t12 = __loadI6432U($l0);
$t13 = ((($t11 << (32 & 63)) | $t12) !== 8390322045907526515);
if ($t13) { break 2; }
break 4;
} while (false);
$t14 = __loadI64(((($l1 < -6917529027641081856)) ? $l0 : $l3));
$t15 = ($t14 === 8390322045806931822);
if ($t15) { break 3; }
} while (false);
$l4 = 0;
} while (false);
$s0 = $l4;
return $s0;
} while (false);
return 1;
}
}
