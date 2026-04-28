<?php
function mou_moa() {
    ob_start(); // Start output buffering
    ?>

    <div class="div-section" id="mou_moa">
            <div class="sub-header"><h4>STATISTIK BILANGAN MOU/MOA DI NEGARA YANG TERLIBAT</h4></div>
            <div class="box-continent">
                <div class="continent-tab active" data-continent="o-eropah">EROPAH</div>
                <div class="continent-tab" data-continent="o-asia">ASIA</div>
                <div class="continent-tab" data-continent="o-amerika">AMERIKA</div>
                <div class="continent-tab" data-continent="o-afrika">AFRIKA</div>
            </div>

                <!-- EROPAH -->
                <div class="div-data-list active" id="o-eropah">
                    <table>
                        <tr>
                            <th>NO</th>
                            <th>NEGARA</th>
                            <th>JUMLAH SEMASA</th>
                        </tr>
                        <tr>
                            <td class="td-no">1</td>
                            <td class="td-country">United Kingdom</td>
                            <td class="td-total"><div class="numbers">12760</div></td>
                        </tr>
                        <tr>
                            <td class="td-no">2</td>
                            <td class="td-country">Russia</td>
                             <td class="td-total"><div class="numbers">558</div></td>
                        </tr>
                        <tr>
                            <td class="td-no">3</td>
                            <td class="td-country">Hungary</td>
                             <td class="td-total"><div class="numbers">1</div></td>
                        </tr>
                    </table>
                </div>

                <!-- ASIA -->
                <div class="div-data-list" id="o-asia">
                    <table>
                        <tr><th>NO</th>
                            <th>NEGARA</th>
                            <th>JUMLAH SEMASA</th>
                        </tr>
                        <tr>
                            <td class="td-no">1</td>
                            <td class="td-country">Japan</td>
                             <td class="td-total"><div class="numbers">80</div></td>
                        </tr>
                        <tr>
                            <td class="td-no">2</td>
                            <td class="td-country">Korea</td>
                             <td class="td-total"><div class="numbers">85</div></td>
                        </tr>
                        <tr>
                            <td class="td-no">3</td>
                            <td class="td-country">China</td>
                             <td class="td-total"><div class="numbers">90</div></td>
                        </tr>
                    </table>
                </div>


                <!-- AMERIKA -->
                <div class="div-data-list" id="o-amerika">
                    <table>
                        <tr>
                            <th>NO</th>
                            <th>NEGARA</th>
                            <th>JUMLAH SEMASA</th>
                        </tr>
                        <tr>
                            <td class="td-no">1</td>
                            <td class="td-country">United States</td>
                             <td class="td-total"><div class="numbers">4223</div></td>
                        </tr>
                    </table>
                </div>

                <!-- AFRIKA -->
                <div class="div-data-list" id="o-afrika">
                    <table>
                        <tr>
                            <th>NO</th>
                            <th>NEGARA</th>
                            <th>JUMLAH SEMASA</th>
                        </tr>
                        <tr>
                            <td class="td-no">1</td>
                            <td class="td-country">Egypt</td>
                             <td class="td-total"><div class="numbers">60</div></td>
                        </tr>
                        <tr>
                            <td class="td-no">2</td>
                            <td class="td-country">Afrika Selatan</td>
                             <td class="td-total"><div class="numbers">30</div></td>
                        </tr>
                    </table>
                </div>
        </div>

<?php
   return ob_get_clean(); // Return the buffered output
   }
?>