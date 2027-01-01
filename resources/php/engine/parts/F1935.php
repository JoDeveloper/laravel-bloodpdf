<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1935 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 0;
if (((($l0 & 255) !== 1))) { goto B5; }
$l3 = 0;
$l4 = (namespace\__loadI64($l2 + 16));
$t2 = namespace\__loadI64($l2 + 8);
$l5 = namespace\__add64(((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t2), -4);
if ((((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B10; }
$t4 = ($l5 & 0xFFFFFFFF);
if ($t4 === 0) { goto B18; } elseif ($t4 === 1) { goto B17; } else { goto B18; }
B18:
$t5 = namespace\__loadI32($l2);
if ((((namespace\__loadI32(((($l4 < -6917529027641081856)) ? $l2 : $t5))) !== 1701273968))) { goto B10; }
$l4 = 1;
$l3 = $l0;
goto B9;
B17:
$t8 = namespace\__loadI32($l2);
if (((namespace\f21((($l4 < -6917529027641081856)) ? $l2 : $t8, 1053315, 5)))) { goto B10; }
$l3 = ($l1 << (32 & 63)) | 1;
B10:
$l4 = $l3 & 4294967295;
B9:
$l3 = $l4 | ($l3 & -4294967296);
B5:
return $l3;
}
}
