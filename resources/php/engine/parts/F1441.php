<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1441 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((($l3 <= (0.0)))) { goto B15; }
$l8 = (namespace\__loadF64($l1 + 16));
if ((($l8 <= (0.0)))) { goto B15; }
$l9 = (namespace\__loadF64($l1 + 24));
if ((($l9 <= (0.0)))) { goto B15; }
$l10 = (namespace\__loadF64($l1));
$l11 = $l3 * (0.5);
$l12 = $l10 - $l11;
if (((((F1419::run($l2)) & 1) === 0))) { goto B32; }
$l13 = (namespace\__loadF64($l1 + 8));
$l14 = $l13 - $l11;
$l9 = $l11 + ($l9 + $l13);
$l13 = $l3 + $l12;
$l11 = $l11 + ($l8 + $l10);
$l10 = ($l12 + $l11) * (0.5);
if ((($l13 < $l10))) { goto B31; }
if ((($l10 != $l10))) { goto B31; }
$l15 = $l10;
if ((($l13 != $l10))) { goto B30; }
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
goto B30;
B32:
$l8 = ($l11 + ($l8 + $l10)) + (2.0);
$l10 = $l12 + (-2.0);
$l15 = $l8 - $l10;
$l12 = (namespace\__loadF64($l1 + 8));
$l13 = ($l6 - ($l12 - $l11)) + (2.0);
$l12 = ($l6 - ($l11 + ($l9 + $l12))) + (-2.0);
$l11 = $l13 - $l12;
if ((($l15 < $l11))) { goto B53; }
if ((($l11 != $l11))) { goto B53; }
if ((($l15 == $l11))) { goto B66; }
$l15 = $l11;
goto B53;
B66:
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
B53:
$l14 = $l15 * (0.5);
$l11 = $l13 - $l14;
$l9 = $l8 - $l14;
$l15 = $l14 + $l12;
$l14 = $l10 + $l14;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 2))) { goto B15; }
namespace\f98($l0, 1094001, 2);
F1444::run($l0, $l10, $l12, 1240360);
if (($l16)) { goto B87; }
F1444::run($l0, $l10, $l13, 1240120);
F1444::run($l0, $l8, $l13, 1240120);
F1444::run($l0, $l9, $l11, 1240120);
F1444::run($l0, $l14, $l15, 1240408);
$l17 = $l4;
goto B86;
B87:
F1444::run($l0, $l14, $l15, 1240120);
F1444::run($l0, $l9, $l11, 1240120);
F1444::run($l0, $l8, $l13, 1240120);
F1444::run($l0, $l8, $l12, 1240408);
$l17 = $l5;
B86:
namespace\__storeI32($l7 + 12, (namespace\__loadI32($l17)));
F1445::run($l0, ($l7 + 12) & 0xFFFFFFFF);
F729::run($l0, $l3);
namespace\f98($l0, 1094794, 10);
F1420::run($l0, $l1, $l2, $l6, 8);
namespace\f98($l0, 1094859, 4);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
}
B31:
$l15 = $l13;
B30:
$l13 = $l6 - $l14;
$l8 = $l6 - $l9;
$l6 = $l11 - $l3;
if ((($l6 > $l10))) { goto B118; }
if ((($l10 != $l10))) { goto B118; }
if ((($l6 == $l10))) { goto B124; }
$l6 = $l10;
goto B118;
B124:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
B118:
$l14 = $l13 - $l3;
$l10 = ($l13 + $l8) * (0.5);
if ((($l14 > $l10))) { goto B133; }
if ((($l10 != $l10))) { goto B133; }
$l9 = $l10;
if ((($l14 != $l10))) { goto B132; }
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
goto B132;
B133:
$l9 = $l14;
B132:
$l3 = $l3 + $l8;
if ((($l3 < $l10))) { goto B148; }
if ((($l10 != $l10))) { goto B148; }
if ((($l3 == $l10))) { goto B154; }
$l3 = $l10;
goto B148;
B154:
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l3))[1]))))[1];
B148:
F1442::run($l0, $l4);
$l10 = $l11 - $l12;
F1448::run($l0, $l12, $l9, $l10, $l13 - $l9, 1240528);
F1442::run($l0, $l5);
F1448::run($l0, $l12, $l8, $l10, $l3 - $l8, 1240528);
F1438::run($l0, $l6, $l9, $l6, $l8, $l11, $l8, $l11, $l13, 1240360, 1240120, 1239784);
F1442::run($l0, $l4);
F1438::run($l0, $l12, $l13, $l12, $l8, $l15, $l3, $l15, $l13, 1240360, 1240120, 1239784);
B15:
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
