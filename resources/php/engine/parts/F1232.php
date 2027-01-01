<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1232 {
public static function run($l0) {
$l3 = 0;
$l4 = 0;
$l1 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l2 = namespace\__add64(((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t1), -5);
if ((((3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B4; }
$l3 = (namespace\__loadI32($l0));
$t4 = ($l2 & 0xFFFFFFFF);
if ($t4 === 0) { goto B15; } elseif ($t4 === 1) { goto B13; } elseif ($t4 === 2) { goto B4; } elseif ($t4 === 3) { goto B14; } else { goto B15; }
B15:
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$t5 = namespace\__loadI6432U((($l0 + 1) & 0xFFFFFFFF));
$t6 = namespace\__loadI6432U($l0);
$l1 = ($t5 << (32 & 63)) | $t6;
$s0 = ((int)(($l1 === 8243122671814206829))) | ((int)(($l1 === 8391737100393803369)));
return $s0;
B14:
$l1 = (namespace\__loadI64(((($l1 < -6917529027641081856)) ? $l0 : $l3)));
$s0 = ((int)(($l1 === 7018141357218227572))) | ((int)(($l1 === 8319104478719472240)));
return $s0;
B13:
$l4 = 1;
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$t8 = namespace\__loadI6432U((($l0 + 2) & 0xFFFFFFFF));
$t9 = namespace\__loadI6432U($l0);
if ((((($t8 << (32 & 63)) | $t9) === 8386658447326471539))) { goto B3; }
B4:
$l4 = 0;
B3:
return $l4;
}
}
