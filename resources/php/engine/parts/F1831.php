<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1831 {
public static function run($l0, $l1, $l2) {
$l3 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l3 = 0.0;
$l4 = (namespace\__loadF64($l1 + 16));
if ((($l4 >= (0.0)))) { goto B9; }
$l5 = (namespace\__loadF64($l2 + 16));
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B14; }
$l3 = $l5;
if ((($l5 != (0.0)))) { goto B14; }
$l3 = 0.0;
B14:
$l6 = 0.0;
$l5 = (namespace\__loadF64($l2 + 24));
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B25; }
$l6 = $l5;
if ((($l5 != (0.0)))) { goto B25; }
$l6 = 0.0;
B25:
$l5 = (namespace\__loadF64($l2 + 8));
$l7 = (namespace\__loadF64($l2));
goto B8;
B9:
$l8 = (namespace\__loadF64($l1));
$l7 = $l8;
$l3 = (namespace\__loadF64($l2));
if ((($l8 > $l3))) { goto B44; }
$l7 = $l8;
if ((($l3 != $l3))) { goto B44; }
$l7 = $l3;
if ((($l8 != $l3))) { goto B44; }
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l8))[1]))))[1];
B44:
$l9 = (namespace\__loadF64($l1 + 8));
$l5 = $l9;
$l6 = (namespace\__loadF64($l2 + 8));
if ((($l9 > $l6))) { goto B60; }
$l5 = $l9;
if ((($l6 != $l6))) { goto B60; }
$l5 = $l6;
if ((($l9 != $l6))) { goto B60; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l9))[1]))))[1];
B60:
$l8 = $l8 + $l4;
$t20 = namespace\__loadF64($l2 + 16);
$l3 = $l3 + $t20;
if ((($l8 < $l3))) { goto B73; }
if ((($l3 != $l3))) { goto B73; }
if ((($l8 == $l3))) { goto B81; }
$l8 = $l3;
goto B73;
B81:
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l8))[1]))))[1];
B73:
$t24 = namespace\__loadF64($l1 + 24);
$l9 = $l9 + $t24;
$t25 = namespace\__loadF64($l2 + 24);
$l3 = $l6 + $t25;
if ((($l9 < $l3))) { goto B89; }
if ((($l3 != $l3))) { goto B89; }
if ((($l9 == $l3))) { goto B98; }
$l9 = $l3;
goto B89;
B98:
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
B89:
$l6 = 0.0;
$l3 = 0.0;
$l8 = $l8 - $l7;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B108; }
$l3 = $l8;
if ((($l8 != (0.0)))) { goto B108; }
$l3 = 0.0;
B108:
$l8 = $l9 - $l5;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B8; }
$l6 = 0.0;
if ((($l8 == (0.0)))) { goto B8; }
$l6 = $l8;
B8:
namespace\__storeF64($l0 + 24, $l6);
namespace\__storeF64($l0 + 16, $l3);
namespace\__storeF64($l0 + 8, $l5);
namespace\__storeF64($l0, $l7);
}
}
