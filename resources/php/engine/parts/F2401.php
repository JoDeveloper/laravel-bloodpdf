<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2401 {
public static function run($l0) {
$l3 = 0;
$l4 = 0;
$l1 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l2 = namespace\__add64(((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t1), -5);
if ((((7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
$l3 = (namespace\__loadI32($l0));
$t4 = ($l2 & 0xFFFFFFFF);
if ($t4 === 0) { goto B16; } elseif ($t4 === 1) { goto B5; } elseif ($t4 === 2) { goto B5; } elseif ($t4 === 3) { goto B5; } elseif ($t4 === 4) { goto B18; } elseif ($t4 === 5) { goto B5; } elseif ($t4 === 6) { goto B17; } elseif ($t4 === 7) { goto B15; } else { goto B16; }
B18:
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$t6 = ((namespace\__loadI328U($l0)) + 4294967196) & 0xFFFFFFFF;
if ($t6 === 0) { goto B22; } elseif ($t6 === 1) { goto B5; } elseif ($t6 === 2) { goto B14; } else { goto B5; }
B22:
$l4 = 1;
if ((((namespace\__loadI64((($l0 + 1) & 0xFFFFFFFF))) !== 7957695015191671401))) { goto B5; }
goto B4;
B17:
if (((namespace\f21((($l1 < -6917529027641081856)) ? $l0 : $l3, 1049983, 11)))) { goto B5; }
goto B3;
B16:
$l4 = 1;
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$t11 = namespace\__loadI6432U((($l0 + 1) & 0xFFFFFFFF));
$t12 = namespace\__loadI6432U($l0);
if ((((($t11 << (32 & 63)) | $t12) !== 8245928668605214563))) { goto B5; }
goto B4;
B15:
$l0 = (($l1 < -6917529027641081856)) ? $l0 : $l3;
$l4 = (namespace\__loadI328U($l0));
if ((($l4 === 99))) { goto B47; }
if ((($l4 !== 119))) { goto B5; }
if ((((namespace\f21($l0, 1059146, 12)) === 0))) { goto B3; }
goto B5;
B47:
if ((((namespace\f21($l0, 1058381, 12)) === 0))) { goto B3; }
goto B5;
B14:
$l4 = 1;
if ((((namespace\__loadI64((($l0 + 1) & 0xFFFFFFFF))) === 7312272888394182255))) { goto B4; }
B5:
$l4 = 0;
B4:
$s0 = $l4;
return $s0;
B3:
return 1;
}
}
