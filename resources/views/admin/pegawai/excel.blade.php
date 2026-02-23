<?xml version="1.0" encoding="UTF-8"?>
<?mso-application progid="Excel.Sheet"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:html="http://www.w3.org/TR/REC-html40">
 <DocumentProperties xmlns="urn:schemas-microsoft-com:office:office">
  <Author>{{ htmlspecialchars($user->name) }}</Author>
  <Created>{{ now()->format('Y-m-d\TH:i:s') }}</Created>
  <Title>Data Pegawai - {{ now()->format('d/m/Y') }}</Title>
  <Company>PT. Contoh Perusahaan</Company>
 </DocumentProperties>
 <Styles>
  <Style ss:ID="Header">
   <Font ss:Bold="1" ss:Color="#FFFFFF" ss:Size="12"/>
   <Interior ss:Color="#333333" ss:Pattern="Solid"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#000000"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#000000"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#000000"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#000000"/>
   </Borders>
  </Style>
  <Style ss:ID="Normal">
   <Alignment ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
   </Borders>
  </Style>
  <Style ss:ID="Center">
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
   </Borders>
  </Style>
  <Style ss:ID="StatusAktif">
   <Interior ss:Color="#dcfce7" ss:Pattern="Solid"/>
   <Font ss:Color="#166534" ss:Bold="1"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
   </Borders>
  </Style>
  <Style ss:ID="StatusNonaktif">
   <Interior ss:Color="#fee2e2" ss:Pattern="Solid"/>
   <Font ss:Color="#b91c1c" ss:Bold="1"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
   </Borders>
  </Style>
  <Style ss:ID="SummaryLabel">
   <Font ss:Bold="1" ss:Size="11"/>
   <Alignment ss:Horizontal="Left" ss:Vertical="Center"/>
  </Style>
  <Style ss:ID="SummaryValue">
   <Font ss:Size="11"/>
   <Alignment ss:Horizontal="Left" ss:Vertical="Center"/>
  </Style>
 </Styles>
 
 <!-- Worksheet: Data Pegawai -->
 <Worksheet ss:Name="Data Pegawai">
  <Table ss:ExpandedColumnCount="8" ss:ExpandedRowCount="{{ $pegawais->count() + 1 }}">
   <Column ss:Width="45"/>
   <Column ss:Width="180"/>
   <Column ss:Width="220"/>
   <Column ss:Width="120"/>
   <Column ss:Width="260"/>
   <Column ss:Width="90"/>
   <Column ss:Width="140"/>
   <Column ss:Width="140"/>
   
   <!-- Header Row -->
   <Row ss:Height="25">
    <Cell ss:StyleID="Header"><Data ss:Type="String">No</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Nama</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Email</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Telepon</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Alamat</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Status</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Tanggal Daftar</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Terakhir Update</Data></Cell>
   </Row>
   
   <!-- Data Rows -->
   @foreach($pegawais as $index => $pegawai)
   <Row ss:Height="20">
    <Cell ss:StyleID="Center"><Data ss:Type="Number">{{ $index + 1 }}</Data></Cell>
    <Cell ss:StyleID="Normal"><Data ss:Type="String">{{ htmlspecialchars($pegawai->name) }}</Data></Cell>
    <Cell ss:StyleID="Normal"><Data ss:Type="String">{{ htmlspecialchars($pegawai->email) }}</Data></Cell>
    <Cell ss:StyleID="Normal"><Data ss:Type="String">{{ htmlspecialchars($pegawai->phone ?? '-') }}</Data></Cell>
    <Cell ss:StyleID="Normal"><Data ss:Type="String">{{ htmlspecialchars($pegawai->address ?? '-') }}</Data></Cell>
    <Cell ss:StyleID="{{ $pegawai->is_active ? 'StatusAktif' : 'StatusNonaktif' }}">
     <Data ss:Type="String">{{ $pegawai->is_active ? 'Aktif' : 'Nonaktif' }}</Data>
    </Cell>
    <Cell ss:StyleID="Center"><Data ss:Type="String">{{ $pegawai->created_at->format('d/m/Y H:i') }}</Data></Cell>
    <Cell ss:StyleID="Center"><Data ss:Type="String">{{ $pegawai->updated_at->format('d/m/Y H:i') }}</Data></Cell>
   </Row>
   @endforeach
  </Table>
  <WorksheetOptions xmlns="urn:schemas-microsoft-com:office:excel">
   <FreezePanes/>
   <FrozenNoSplit/>
   <SplitHorizontal>1</SplitHorizontal>
   <TopRowBottomPane>1</TopRowBottomPane>
   <ActivePane>2</ActivePane>
   <Panes>
    <Pane>
     <Number>3</Number>
    </Pane>
    <Pane>
     <Number>2</Number>
    </Pane>
   </Panes>
   <ProtectObjects>False</ProtectObjects>
   <ProtectScenarios>False</ProtectScenarios>
   <PageSetup>
    <Header x:Margin="0.3"/>
    <Footer x:Margin="0.3"/>
    <PageMargins x:Bottom="0.75" x:Left="0.7" x:Right="0.7" x:Top="0.75"/>
    <Print>
     <FitHeight>0</FitHeight>
     <ValidPrinterInfo/>
     <PaperSizeIndex>9</PaperSizeIndex>
     <Scale>100</Scale>
    </Print>
   </PageSetup>
   <Selected/>
   <DoNotDisplayGridlines/>
  </WorksheetOptions>
 </Worksheet>
 
 <!-- Worksheet: Summary -->
 <Worksheet ss:Name="Summary">
  <Table>
   <Column ss:Width="150"/>
   <Column ss:Width="100"/>
   
   <Row ss:Height="30">
    <Cell ss:StyleID="SummaryLabel"><Data ss:Type="String"><b>📊 RINGKASAN DATA PEGAWAI</b></Data></Cell>
   </Row>
   <Row ss:Height="5"/>
   <Row>
    <Cell ss:StyleID="SummaryLabel"><Data ss:Type="String">Total Pegawai</Data></Cell>
    <Cell ss:StyleID="SummaryValue"><Data ss:Type="Number">{{ $pegawais->count() }}</Data></Cell>
   </Row>
   <Row>
    <Cell ss:StyleID="SummaryLabel"><Data ss:Type="String">Pegawai Aktif</Data></Cell>
    <Cell ss:StyleID="SummaryValue"><Data ss:Type="Number">{{ $pegawais->where('is_active', true)->count() }}</Data></Cell>
   </Row>
   <Row>
    <Cell ss:StyleID="SummaryLabel"><Data ss:Type="String">Pegawai Nonaktif</Data></Cell>
    <Cell ss:StyleID="SummaryValue"><Data ss:Type="Number">{{ $pegawais->where('is_active', false)->count() }}</Data></Cell>
   </Row>
   <Row ss:Height="10"/>
   <Row>
    <Cell ss:StyleID="SummaryLabel"><Data ss:Type="String">Tanggal Export</Data></Cell>
    <Cell ss:StyleID="SummaryValue"><Data ss:Type="String">{{ now()->format('d/m/Y H:i:s') }}</Data></Cell>
   </Row>
   <Row>
    <Cell ss:StyleID="SummaryLabel"><Data ss:Type="String">Dicetak Oleh</Data></Cell>
    <Cell ss:StyleID="SummaryValue"><Data ss:Type="String">{{ htmlspecialchars($user->name) }} ({{ $user->role }})</Data></Cell>
   </Row>
  </Table>
  <WorksheetOptions xmlns="urn:schemas-microsoft-com:office:excel">
   <ProtectObjects>False</ProtectObjects>
   <ProtectScenarios>False</ProtectScenarios>
   <PageSetup>
    <Header x:Margin="0.3"/>
    <Footer x:Margin="0.3"/>
    <PageMargins x:Bottom="0.75" x:Left="0.7" x:Right="0.7" x:Top="0.75"/>
   </PageSetup>
  </WorksheetOptions>
 </Worksheet>
</Workbook>