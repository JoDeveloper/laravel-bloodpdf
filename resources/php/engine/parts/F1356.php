<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1356 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = namespace\__add64(((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t1), -4);
if ((((4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B7; }
$l3 = (namespace\__loadI32($l0));
$t4 = ($l2 & 0xFFFFFFFF);
if ($t4 === 0) { goto B21; } elseif ($t4 === 1) { goto B20; } elseif ($t4 === 2) { goto B19; } elseif ($t4 === 3) { goto B7; } elseif ($t4 === 4) { goto B18; } else { goto B21; }
B21:
$l4 = 1;
$l0 = (namespace\__loadI32(((($l1 < -6917529027641081856)) ? $l0 : $l3)));
if ((($l0 === 1635018093))) { goto B6; }
if ((($l0 === 1684104552))) { goto B6; }
if ((($l0 !== 1802398060))) { goto B7; }
goto B6;
B20:
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$t9 = namespace\__loadI6432U((($l0 + 1) & 0xFFFFFFFF));
$t10 = namespace\__loadI6432U($l0);
$l1 = ($t9 << (32 & 63)) | $t10;
$s0 = ((int)(($l1 === 7308344291455428980))) | ((int)(($l1 === 7308349836258538611)));
return $s0;
B19:
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$t11 = namespace\__loadI6432U((($l0 + 2) & 0xFFFFFFFF));
$t12 = namespace\__loadI6432U($l0);
if ((((($t11 << (32 & 63)) | $t12) !== 8390322045907526515))) { goto B7; }
goto B5;
B18:
if ((((namespace\__loadI64(((($l1 < -6917529027641081856)) ? $l0 : $l3))) === 8390322045806931822))) { goto B5; }
B7:
$l4 = 0;
B6:
$s0 = $l4;
return $s0;
B5:
return 1;
}
}
