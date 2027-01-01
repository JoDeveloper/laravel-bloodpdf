<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F924 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = 0.0;
$l6 = 0.0;
if ((((namespace\__loadI328U($l1 + 3036)) !== 1))) { goto B8; }
$l7 = ($l1 + 1376) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U((($l1 + 1392) & 0xFFFFFFFF)));
if ((((namespace\__loadI328U((($l1 + 1440) & 0xFFFFFFFF))) === 0))) { goto B18; }
$l9 = ($l1 + 1424) & 0xFFFFFFFF;
if (((($l8 & 255) === 0))) { goto B17; }
if (((($l4 & 1) === 0))) { goto B17; }
$t7 = namespace\f253($l7, $l2);
$l5 = -$t7;
goto B15;
B18:
if (($l8 & 255)) { goto B16; }
$l5 = 0.0;
goto B15;
B17:
$l5 = (namespace\f253($l9, $l2));
goto B15;
B16:
$t10 = namespace\f253($l7, $l2);
$l5 = -$t10;
B15:
$l4 = 0;
$l8 = (namespace\__loadI328U((($l1 + 1368) & 0xFFFFFFFF)));
if ((($l8 === 0))) { goto B45; }
if (((((int)(($l3 < (0.0)))) === 0))) { goto B44; }
if ((($l8 === 2))) { goto B45; }
$t15 = namespace\__loadF64((($l1 + 1360) & 0xFFFFFFFF));
$l4 = ((int)(($l8 !== 3))) | ((int)(($t15 == (0.0))));
B45:
$l8 = (namespace\__loadI328U((($l1 + 1416) & 0xFFFFFFFF)));
if ((($l8 === 0))) { goto B57; }
if (((((int)(($l3 < (0.0)))) === 0))) { goto B63; }
if (($l4)) { goto B44; }
$l6 = 0.0;
if ((($l8 === 2))) { goto B8; }
if ((($l8 !== 3))) { goto B62; }
if ((((namespace\__loadF64((($l1 + 1408) & 0xFFFFFFFF))) == (0.0)))) { goto B62; }
goto B8;
B63:
if (($l4)) { goto B44; }
B62:
$l1 = ($l1 + 1400) & 0xFFFFFFFF;
$l6 = 0.0;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B83; }
$l6 = $l3;
if ((($l3 != (0.0)))) { goto B83; }
$l6 = 0.0;
B83:
$t27 = namespace\f253($l1, $l6);
$l6 = -$t27;
goto B8;
B57:
$l6 = 0.0;
if ((($l4 === 0))) { goto B8; }
B44:
$l1 = ($l1 + 1352) & 0xFFFFFFFF;
$l6 = 0.0;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B101; }
$l6 = $l3;
if ((($l3 != (0.0)))) { goto B101; }
$l6 = 0.0;
B101:
$l6 = (namespace\f253($l1, $l6));
B8:
namespace\__storeF64($l0, $l5);
namespace\__storeF64($l0 + 8, $l6);
}
}
