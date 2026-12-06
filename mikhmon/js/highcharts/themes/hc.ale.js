/**
 * ALE ID theme for Highcharts JS
 * @author Laksamadi Guko
 */

Highcharts.theme = {
	colors: ["#00f0ff", "#2dd4bf", "#2563eb", "#bf00ff", "#ffc107"],
	chart: {
		backgroundColor: '#0b1526',
		borderColor: 'rgba(0,240,255,.16)',
		borderWidth: 1,
		className: 'dark-chart',
		plotBackgroundColor: '#0b1526',
		plotBorderColor: 'rgba(0,240,255,.16)',
		plotBorderWidth: 1,
		height: '300px'
	},
	title: {
		style: {
			color: '#f3f4f5',
			font: 'bold 14px "Trebuchet MS", Verdana, sans-serif, Roboto,"Seggoe UI"'
		}
	},
	subtitle: {
		style: {
			color: '#f3f4f5',
			font: 'bold 12px "Trebuchet MS", Verdana, sans-serif'
		}
	},
	xAxis: {
		gridLineColor: 'rgba(142,163,189,.14)',
		gridLineWidth: 1,
		labels: {
			style: {
				color: '#8ea3bd'
			}
		},
		lineColor: 'rgba(0,240,255,.16)',
		tickColor: 'rgba(0,240,255,.16)',
		title: {
			style: {
				color: '#8ea3bd',
				fontWeight: 'bold',
				fontSize: '12px',
				fontFamily: 'bold 16px "Trebuchet MS", Verdana, sans-serif, Roboto,"Seggoe UI"'

			}
		}
	},
	yAxis: {
		gridLineColor: 'rgba(142,163,189,.14)',
		labels: {
			style: {
				color: '#8ea3bd'
			}
		},
		lineColor: 'rgba(0,240,255,.16)',
		minorTickInterval: null,
		tickColor: 'rgba(0,240,255,.16)',
		tickWidth: 1,
		title: {
			style: {
				color: '#8ea3bd',
				fontWeight: 'bold',
				fontSize: '12px',
				fontFamily: 'bold 16px "Trebuchet MS", Verdana, sans-serif, Roboto,"Seggoe UI"'
			}
		}
	},
	plotOptions: {
		series: {
			fillOpacity: 0.1
		}
	},
	tooltip: {
		backgroundColor: 'rgba(9, 17, 31, 0.92)',
		borderColor: 'rgba(0,240,255,.35)',
		style: {
			color: '#e8f4ff'
		}
	},
	legend: {
		itemStyle: {
			font: '9pt Inter, Trebuchet MS, Verdana, sans-serif',
			color: '#b9cee2'
		},
		itemHoverStyle: {
			color: '#00f0ff'
		},
		itemHiddenStyle: {
			color: '#3a4a60'
		}
	},
	credits: {
		enabled: 0,
	}

};

// Apply the theme
var highchartsOptions = Highcharts.setOptions(Highcharts.theme);