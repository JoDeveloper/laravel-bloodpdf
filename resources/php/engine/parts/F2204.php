<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2204 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((($l1 > 127))) { goto B17; }
if (((((($l1 & 95) + 4294967231) & 0xFFFFFFFF) >= 26))) { goto B20; }
$l3 = 1;
goto B11;
B20:
if ((((($l1 + 4294967248) & 0xFFFFFFFF) < 10))) { goto B12; }
if ((($l1 === 39))) { goto B16; }
if ((($l1 === 95))) { goto B14; }
$l3 = (($l1 === 59)) ? 5 : (((($l1 & 125) === 44)) ? 5 : 0);
goto B11;
B17:
$l3 = 0;
if ((((($l1 + 4294959062) & 0xFFFFFFFF) < 5))) { goto B10; }
$l4 = ($l1 + 4294959008) & 0xFFFFFFFF;
if ((($l4 > 9))) { goto B15; }
if ((((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 961) === 0))) { goto B15; }
goto B10;
B16:
$l3 = 4;
goto B11;
B15:
if ((((($l1 + 4294959092) & 0xFFFFFFFF) < 4))) { goto B10; }
if ((($l1 === 173))) { goto B10; }
if ((($l1 === 65279))) { goto B10; }
$l4 = $l1 & 2097136;
if ((($l4 === 65024))) { goto B10; }
if ((((($l1 + 4294049536) & 0xFFFFFFFF) < 240))) { goto B10; }
if (((F75::run($l1)) & 1)) { goto B10; }
$l3 = 4;
$t15 = ($l1 + 4294902195) & 0xFFFFFFFF;
if ($t15 === 0) { goto B14; } elseif ($t15 === 1) { goto B14; } elseif ($t15 === 2) { goto B14; } elseif ($t15 === 3) { goto B13; } elseif ($t15 === 4) { goto B63; } elseif ($t15 === 5) { goto B11; } elseif ($t15 === 6) { goto B63; } elseif ($t15 === 7) { goto B13; } else { goto B64; }
B64:
$t16 = ($l1 + 4294959041) & 0xFFFFFFFF;
if ($t16 === 0) { goto B14; } elseif ($t16 === 1) { goto B14; } elseif ($t16 === 2) { goto B63; } elseif ($t16 === 3) { goto B63; } elseif ($t16 === 4) { goto B63; } elseif ($t16 === 5) { goto B13; } else { goto B68; }
B68:
$t17 = ($l1 + 4294902256) & 0xFFFFFFFF;
if ($t17 === 0) { goto B13; } elseif ($t17 === 1) { goto B63; } elseif ($t17 === 2) { goto B63; } elseif ($t17 === 3) { goto B11; } elseif ($t17 === 4) { goto B13; } else { goto B72; }
B72:
if ((((($l1 + 4294965748) & 0xFFFFFFFF) < 2))) { goto B13; }
if ((((($l1 + 4294959080) & 0xFFFFFFFF) < 2))) { goto B11; }
$t20 = ($l1 + 4294959068) & 0xFFFFFFFF;
if ($t20 === 0) { goto B11; } elseif ($t20 === 1) { goto B63; } elseif ($t20 === 2) { goto B63; } elseif ($t20 === 3) { goto B11; } else { goto B80; }
B80:
if ((((($l1 + 4294902221) & 0xFFFFFFFF) < 2))) { goto B14; }
if ((($l1 === 183))) { goto B11; }
if ((($l1 === 894))) { goto B13; }
if ((($l1 === 903))) { goto B11; }
if ((($l1 === 1375))) { goto B11; }
if ((($l1 === 1417))) { goto B13; }
if ((($l1 === 1524))) { goto B11; }
if ((($l1 === 1644))) { goto B13; }
if ((($l1 === 2040))) { goto B13; }
if ((($l1 === 8239))) { goto B14; }
if ((($l1 === 8276))) { goto B14; }
if ((($l1 === 65287))) { goto B11; }
if ((($l1 === 65292))) { goto B13; }
if ((($l1 === 65307))) { goto B13; }
if ((($l1 === 65343))) { goto B14; }
B63:
if ((((($l1 + 4294901990) & 0xFFFFFFFF) < 4294903622))) { goto B115; }
$l3 = 1228408;
$l5 = 23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((($l5 === 0))) { goto B115; }
$l6 = (namespace\__loadI3216U($l3));
$l7 = ($l3 + 2) & 0xFFFFFFFF;
$l3 = $l7;
if ((($l1 < $l6))) { continue 1; }
$l3 = $l7;
if ((($l1 < (($l6 + 10) & 0xFFFFFFFF)))) { goto B12; }
continue 1;
}
B115:
$l3 = 0;
if ((((((int)(((($l1 + 4294955003) & 0xFFFFFFFF) < 3))) | ((((int)(((($l1 + 4294954975) & 0xFFFFFFFF) < 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(((($l1 + 4294954952) & 0xFFFFFFFF) < 5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(((($l1 + 4294954959) & 0xFFFFFFFF) < 5))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(((($l1 + 4294954944) & 0xFFFFFFFF) < 192))) | ((((int)(((($l1 + 4294953984) & 0xFFFFFFFF) < 6592))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(((($l1 + 4294903552) & 0xFFFFFFFF) < 512))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(((($l1 + 4294947328) & 0xFFFFFFFF) < 20992))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF))) { goto B11; }
if ((((($l1 + 4294901914) & 0xFFFFFFFF) < 58))) { goto B11; }
if ((($l4 === 12784))) { goto B11; }
if (((($l1 & 1966080) === 131072))) { goto B11; }
if ((($l1 > 191))) { goto B147; }
$l3 = ((namespace\__shru64(297241973452963840, ((($l1 + 4294967168) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
goto B146;
B147:
if ((($l1 > 255))) { goto B153; }
$l3 = ((namespace\__shru64(-36028797027352577, ((($l1 + 4294967104) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
goto B146;
B153:
$l3 = 0;
if ((($l1 > 261183))) { goto B146; }
namespace\__store24($l2 + 8, 0, 1853, 1066294);
$l3 = (F2207::run(($l2 + 8) & 0xFFFFFFFF, $l1));
B146:
$l3 = $l3 & 1;
goto B11;
B14:
$l3 = 3;
goto B11;
B13:
$l3 = 5;
goto B11;
B12:
$l3 = 2;
B11:
$l1 = (namespace\__loadI328U($l0));
$l4 = $l1 & 7;
namespace\__storeI328($l0, ((($l4 === 1)) ? 8 : 0) | $l3);
$l3 = ((int)(($l3 === 1))) & (((int)(((($l4 + 4294967292) & 0xFFFFFFFF) < 4294967293))) & ((int)((($l1 & 15) !== 12))));
B10:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
}
}
